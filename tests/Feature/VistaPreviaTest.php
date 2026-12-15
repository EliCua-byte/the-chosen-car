<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class VistaPreviaTest extends TestCase
{
    #[DataProvider('rutasDeVistas')]
    public function test_las_vistas_abren_sin_datos_en_la_base(string $ruta, string $vista): void
    {
        $this->get($ruta)->assertOk()->assertViewIs($vista);
    }

    public static function rutasDeVistas(): array
    {
        return [
            'inicio de sesión' => ['/login', 'login'],
            'listado de vehículos' => ['/vehiculos', 'vehiculos.index'],
            'inicio' => ['/inicio', 'inicio'],
            'búsqueda' => ['/buscar?marcaSelecionada=Toyota', 'buscar'],
            'registro de vehículo' => ['/registro', 'registrar'],
            'checkout' => ['/vista-previa/comprar/1', 'compras.checkout'],
            'detalle de compra' => ['/mis-compras/1', 'compras.show'],
            'administración' => ['/admin/catalogos', 'admin.catalogos.index'],
        ];
    }

    public function test_mis_compras_abre_la_orden_de_ejemplo(): void
    {
        $this->get('/mis-compras')->assertRedirectToRoute('compras.show', ['compra' => 1]);
    }

    public function test_el_registro_devuelve_los_modelos_de_la_marca(): void
    {
        $this->getJson('/registro?Marca=1')->assertExactJson([
            ['ModeloID' => 1, 'nombre' => 'Corolla'],
        ]);
    }

    public function test_los_formularios_indican_que_su_accion_esta_pendiente(): void
    {
        $this->post(route('compras.store'))->assertStatus(501);
    }
}
