<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VehiculoCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_vendedor_puede_registrar_consultar_editar_y_eliminar_su_vehiculo(): void
    {
        $disco = Storage::fake('public');
        $vendedor = $this->crearVendedor('vendedor@example.test');
        $otroVendedor = $this->crearVendedor('otro@example.test');
        $datos = $this->datosDeVehiculo();
        $foto = UploadedFile::fake()->createWithContent(
            'auto.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aangAAAAASUVORK5CYII='),
        );

        $this->actingAs($vendedor)->post(route('vehiculos.store'), $datos + [
            'imagenes' => [$foto],
            'VendedorID' => $otroVendedor->getKey(),
            'Estado' => 'publicado',
        ])->assertSessionHasNoErrors();

        $vehiculo = $vendedor->vehiculos()->firstOrFail();
        $this->assertDatabaseHas('vehiculos', [
            'VehiculoID' => $vehiculo->getKey(),
            'VendedorID' => $vendedor->getKey(),
            'Estado' => 'registrado',
            'VIN' => 'CRUD2022000000011',
        ]);
        $rutaFoto = $vehiculo->imagenes()->firstOrFail()->URL;
        $disco->assertExists($rutaFoto);

        $this->get(route('vehiculos.index'))->assertOk()->assertSee('CRUD2022000000011');
        $this->get(route('vehiculos.show', $vehiculo))->assertOk()
            ->assertSee('Toyota Corolla 2022')
            ->assertSee($rutaFoto);
        $this->get(route('vehiculos.edit', $vehiculo))->assertOk()->assertSee('Editar vehículo');

        $this->put(route('vehiculos.update', $vehiculo), array_replace($datos, ['Precio' => '302500.50']))
            ->assertRedirectToRoute('vehiculos.show', $vehiculo);
        $this->assertDatabaseHas('vehiculos', ['VehiculoID' => $vehiculo->getKey(), 'Precio' => '302500.50']);
        $disco->assertExists($rutaFoto);

        $otroVendedor->favoritos()->attach($vehiculo);
        $this->delete(route('vehiculos.destroy', $vehiculo))->assertRedirectToRoute('vehiculos.index');
        $this->assertDatabaseMissing('vehiculos', ['VehiculoID' => $vehiculo->getKey()]);
        $this->assertDatabaseMissing('imagenes', ['VehiculoID' => $vehiculo->getKey()]);
        $this->assertDatabaseMissing('favoritos', ['VehiculoID' => $vehiculo->getKey()]);
        $disco->assertMissing($rutaFoto);
        $this->get(route('vehiculos.show', $vehiculo))->assertNotFound();
    }

    public function test_el_alta_rechaza_datos_invalidos_y_vin_duplicado(): void
    {
        $vendedor = $this->crearVendedor('vendedor@example.test');
        $datos = $this->datosDeVehiculo();
        $vendedor->vehiculos()->create(array_replace($datos, ['VIN' => strtoupper($datos['VIN'])]));

        $this->actingAs($vendedor)->from(route('vehiculos.create'))->post(route('vehiculos.store'), array_replace($datos, [
            'ModeloID' => 999,
            'Kilometraje' => -1,
            'Precio' => '25.001',
        ]))->assertRedirectToRoute('vehiculos.create')
            ->assertSessionHasErrors(['ModeloID', 'Kilometraje', 'VIN', 'Precio', 'imagenes']);

        $this->assertDatabaseCount('vehiculos', 1);
        $this->assertDatabaseCount('imagenes', 0);
    }

    public function test_un_vendedor_no_puede_acceder_a_vehiculos_ajenos(): void
    {
        $propietario = $this->crearVendedor('propietario@example.test');
        $otroVendedor = $this->crearVendedor('otro@example.test');
        $datos = $this->datosDeVehiculo();
        $vehiculo = $propietario->vehiculos()->create($datos);

        $this->actingAs($otroVendedor)->get(route('vehiculos.index'))->assertOk()->assertDontSee($datos['VIN']);
        $this->get(route('vehiculos.show', $vehiculo))->assertNotFound();
        $this->get(route('vehiculos.edit', $vehiculo))->assertNotFound();
        $this->put(route('vehiculos.update', $vehiculo), $datos)->assertNotFound();
        $this->delete(route('vehiculos.destroy', $vehiculo))->assertNotFound();
        $this->assertModelExists($vehiculo);
    }

    public function test_el_crud_protege_el_historial_y_el_estado_del_vehiculo(): void
    {
        $vendedor = $this->crearVendedor('vendedor@example.test');
        $datos = $this->datosDeVehiculo();
        $vehiculo = $vendedor->vehiculos()->create($datos);
        $publicacion = $vehiculo->publicaciones()->create([
            'Titulo' => 'Anuncio asociado',
            'PrecioPublicado' => $datos['Precio'],
            'Estado' => 'borrador',
        ]);

        $this->actingAs($vendedor)->from(route('vehiculos.show', $vehiculo))
            ->delete(route('vehiculos.destroy', $vehiculo))
            ->assertRedirectToRoute('vehiculos.show', $vehiculo)
            ->assertSessionHasErrors('vehiculo');
        $this->assertModelExists($vehiculo);
        $this->assertModelExists($publicacion);

        $vehiculo->Estado = 'aprobado';
        $vehiculo->save();

        $this->get(route('vehiculos.edit', $vehiculo))->assertConflict();
        $this->put(route('vehiculos.update', $vehiculo), $datos)->assertConflict();
        $this->get(route('publicaciones.create', $vehiculo))->assertOk()
            ->assertViewIs('vendedor.publicaciones.create')
            ->assertSee('Toyota Corolla');
    }

    private function crearVendedor(string $correo): Usuario
    {
        DB::table('roles')->insertOrIgnore(['Nombre' => 'vendedor']);
        $usuarioId = DB::table('usuarios')->insertGetId([
            'RolID' => DB::table('roles')->where('Nombre', 'vendedor')->value('RolID'),
            'Nombre' => 'Persona',
            'Apellidos' => 'De prueba',
            'Correo' => $correo,
            'PasswordHash' => Hash::make('clave-de-prueba'),
        ]);

        return Usuario::query()->findOrFail($usuarioId);
    }

    private function datosDeVehiculo(): array
    {
        $marcaId = DB::table('marcas')->insertGetId(['Nombre' => 'Toyota']);
        $modeloId = DB::table('modelos')->insertGetId(['Nombre' => 'Corolla', 'MarcaID' => $marcaId]);

        return [
            'ModeloID' => $modeloId,
            'Anio' => 2022,
            'Kilometraje' => 40000,
            'VIN' => 'crud2022000000011',
            'Color' => 'Blanco',
            'Transmision' => 'automatica',
            'Combustible' => 'gasolina',
            'Precio' => '294000.00',
            'Descripcion' => 'Vehículo de prueba.',
        ];
    }
}
