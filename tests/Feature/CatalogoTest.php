<?php

namespace Tests\Feature;

use Database\Seeders\CatalogoDemostracionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CatalogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_catalogo_vacio_abre_con_un_paginador(): void
    {
        $this->get('/catalogo')->assertOk()
            ->assertViewHas('publicaciones', fn ($publicaciones) => $publicaciones->total() === 0);
    }

    public function test_los_datos_de_demostracion_se_muestran_sin_duplicarse(): void
    {
        $borrador = $this->crearPublicacion('Auto en borrador', 'borrador');

        $this->seed(CatalogoDemostracionSeeder::class);
        $this->seed(CatalogoDemostracionSeeder::class);

        $this->get('/catalogo')->assertOk()
            ->assertViewHas('publicaciones', fn ($publicaciones) => $publicaciones->total() === 3)
            ->assertSee('Toyota Corolla 2022')
            ->assertSee('Honda Civic 2021')
            ->assertSee('Toyota Prius 2023')
            ->assertSee('Sin foto disponible')
            ->assertDontSee('Auto en borrador');

        $this->get('/catalogo?combustible=hibrido')->assertOk()
            ->assertSee('Toyota Prius 2023')
            ->assertDontSee('Toyota Corolla 2022');

        $publicacion = DB::table('publicaciones')->where('Titulo', 'Toyota Prius 2023')->value('PublicacionID');
        $this->get('/vehiculos/'.$publicacion)->assertOk()
            ->assertSee('Toyota Prius 2023')
            ->assertSee('Publicación de demostración del catálogo.');

        $this->assertDatabaseHas('publicaciones', ['PublicacionID' => $borrador, 'Estado' => 'borrador']);
    }

    public function test_el_catalogo_muestra_publicaciones_activas_y_aplica_los_filtros(): void
    {
        $this->crearPublicacion('Auto del catálogo');
        $this->crearPublicacion('Auto en borrador', 'borrador');

        $this->get('/catalogo?marca_id=1&transmision=manual&combustible=gasolina&precio_max=250000&q=Corolla')
            ->assertOk()
            ->assertSee('Auto del catálogo')
            ->assertDontSee('Auto en borrador');

        $this->get('/catalogo?q=2021')->assertOk()->assertSee('Auto del catálogo');

        foreach (['marca_id=999', 'transmision=automatica', 'combustible=diesel', 'precio_max=1', 'q=Honda'] as $filtro) {
            $this->get('/catalogo?'.$filtro)->assertOk()->assertDontSee('Auto del catálogo');
        }
    }

    public function test_el_detalle_muestra_el_registro_solicitado_y_oculta_el_borrador(): void
    {
        $publicacion = $this->crearPublicacion('Auto con foto');
        $borrador = $this->crearPublicacion('Auto en borrador', 'borrador');

        DB::table('imagenes')->insert(['VehiculoID' => 1, 'URL' => 'auto.jpg', 'Tipo' => 'vehiculo']);
        $mecanico = DB::table('mecanicos')->insertGetId([
            'UsuarioID' => 1,
            'NumeroCertificacion' => 'MEC-1',
        ]);
        $inspeccion = DB::table('inspecciones')->insertGetId([
            'VehiculoID' => 1,
            'MecanicoID' => $mecanico,
            'Resultado' => 'aprobado',
            'KilometrajeInspeccion' => 23000,
        ]);
        DB::table('certificados')->insert(['InspeccionID' => $inspeccion, 'Codigo' => 'CERT-1']);

        $this->get('/catalogo')->assertOk()
            ->assertViewHas('publicaciones', fn ($publicaciones) => $publicaciones->items()[0]->CodigoCertificado === 'CERT-1');

        $this->get('/vehiculos/'.$publicacion)
            ->assertOk()
            ->assertSee('Auto con foto')
            ->assertSee('Ana Torres')
            ->assertSee('storage/auto.jpg')
            ->assertSee('CERT-1');

        $this->get('/vehiculos/'.$borrador)->assertNotFound();
        $this->get('/vehiculos/999')->assertNotFound();
    }

    public function test_el_checkout_abre_la_publicacion_activa_solicitada(): void
    {
        $publicacion = $this->crearPublicacion('Auto para comprar');
        $borrador = $this->crearPublicacion('Auto en borrador', 'borrador');

        $this->get('/comprar/'.$publicacion)
            ->assertOk()
            ->assertViewIs('compras.checkout')
            ->assertSee('Auto para comprar');

        $this->get('/comprar/'.$borrador)->assertNotFound();
    }

    private function crearPublicacion(string $titulo, string $estado = 'activa'): int
    {
        DB::table('roles')->insertOrIgnore(['RolID' => 1, 'Nombre' => 'vendedor']);
        DB::table('usuarios')->insertOrIgnore([
            'UsuarioID' => 1,
            'RolID' => 1,
            'Nombre' => 'Ana',
            'Apellidos' => 'Torres',
            'Correo' => 'ana@example.com',
            'PasswordHash' => 'prueba',
        ]);
        DB::table('marcas')->insertOrIgnore(['MarcaID' => 1, 'Nombre' => 'Toyota']);
        DB::table('modelos')->insertOrIgnore(['ModeloID' => 10, 'MarcaID' => 1, 'Nombre' => 'Corolla']);
        DB::table('vehiculos')->insertOrIgnore([
            'VehiculoID' => 1,
            'VendedorID' => 1,
            'ModeloID' => 10,
            'Anio' => 2021,
            'Kilometraje' => 23000,
            'Transmision' => 'manual',
            'Combustible' => 'gasolina',
            'Precio' => 225000,
        ]);

        return DB::table('publicaciones')->insertGetId([
            'VehiculoID' => 1,
            'Titulo' => $titulo,
            'PrecioPublicado' => 250000,
            'Estado' => $estado,
        ]);
    }
}
