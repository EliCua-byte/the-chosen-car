<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_vendedor_inicia_sesion_y_accede_a_sus_vistas(): void
    {
        $this->iniciarSesion('vendedor', 'vehiculos.index');

        $this->get('/mis-vehiculos')->assertOk()->assertViewIs('vendedor.vehicuos.index');
        $this->get('/mis-vehiculos/crear')->assertOk()->assertViewIs('vendedor.vehicuos.create');
        $this->get('/taller/inspecciones')->assertForbidden();
    }

    public function test_el_mecanico_inicia_sesion_y_accede_a_sus_vistas(): void
    {
        $this->iniciarSesion('mecanico', 'inspecciones.index');

        $this->get('/taller/inspecciones')->assertOk()->assertViewIs('mecanico.inspecciones.index');
        $this->get('/taller/inspecciones/crear/12')->assertOk()->assertViewIs('mecanico.inspecciones.create');
        $this->get('/taller/reparaciones/1/editar')->assertOk()->assertViewIs('mecanico.repraciones.edit');
        $this->get('/mis-vehiculos')->assertForbidden();
        $this->post('/mis-vehiculos')->assertForbidden();
    }

    public function test_los_paneles_requieren_iniciar_sesion(): void
    {
        $this->get('/mis-vehiculos')->assertRedirectToRoute('login');
        $this->get('/taller/inspecciones')->assertRedirectToRoute('login');
        $this->post('/taller/inspecciones')->assertRedirectToRoute('login');
    }

    #[DataProvider('credencialesRechazadas')]
    public function test_el_login_rechaza_credenciales_invalidas(string $rol, string $estado, string $password): void
    {
        $usuario = $this->crearUsuario($rol, $estado);

        $this->from('/login')->post('/login', [
            'email' => $usuario->Correo,
            'password' => $password,
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public static function credencialesRechazadas(): array
    {
        return [
            'contraseña incorrecta' => ['vendedor', 'activo', 'incorrecta'],
            'cuenta bloqueada' => ['mecanico', 'bloqueado', 'clave-de-prueba'],
            'rol fuera de alcance' => ['comprador', 'activo', 'clave-de-prueba'],
        ];
    }

    public function test_el_usuario_puede_cerrar_sesion(): void
    {
        $this->iniciarSesion('vendedor', 'vehiculos.index');

        $this->post('/logout')->assertRedirectToRoute('catalogo.index');
        $this->assertGuest();
        $this->get('/mis-vehiculos')->assertRedirectToRoute('login');
    }

    private function iniciarSesion(string $rol, string $ruta): void
    {
        $usuario = $this->crearUsuario($rol);

        $this->post('/login', [
            'email' => $usuario->Correo,
            'password' => 'clave-de-prueba',
        ])->assertRedirectToRoute($ruta);

        $this->assertAuthenticatedAs($usuario);
    }

    private function crearUsuario(string $rol, string $estado = 'activo'): Usuario
    {
        $rolId = DB::table('roles')->insertGetId(['Nombre' => $rol]);
        $usuarioId = DB::table('usuarios')->insertGetId([
            'RolID' => $rolId,
            'Nombre' => 'Persona',
            'Apellidos' => 'De prueba',
            'Correo' => 'cuenta@example.test',
            'PasswordHash' => Hash::make('clave-de-prueba'),
            'Estado' => $estado,
        ]);

        return Usuario::query()->findOrFail($usuarioId);
    }
}
