<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class VistaPreviaTest extends TestCase
{
    #[DataProvider('rutasDeVistas')]
    public function test_las_vistas_abren_sin_datos_en_la_base(string $ruta): void
    {
        $this->get($ruta)->assertOk();
    }

    public static function rutasDeVistas(): array
    {
        return [
            'catálogo' => ['/'],
            'listado de vehículos' => ['/vehiculos'],
            'detalle de Toyota' => ['/vehiculos/1'],
            'detalle de Honda' => ['/vehiculos/2'],
            'inicio' => ['/inicio'],
            'búsqueda' => ['/buscar?marcaSelecionada=Toyota'],
            'registro de vehículo' => ['/registro'],
            'panel de vendedor' => ['/mis-vehiculos'],
            'alta de vehículo' => ['/mis-vehiculos/crear'],
            'alta de publicación' => ['/mis-vehiculos/12/publicar'],
            'panel de taller' => ['/taller/inspecciones'],
            'alta de inspección' => ['/taller/inspecciones/crear/12'],
            'edición de reparación' => ['/taller/reparaciones/1/editar'],
            'checkout' => ['/comprar/1'],
            'detalle de compra' => ['/mis-compras/1'],
            'administración' => ['/admin/catalogos'],
        ];
    }

    public function test_el_detalle_corresponde_a_la_publicacion_solicitada(): void
    {
        $this->get('/vehiculos/2')->assertOk()->assertSee('Honda Civic');
        $this->get('/vehiculos/999')->assertNotFound();
    }

    public function test_el_registro_devuelve_los_modelos_de_la_marca(): void
    {
        $this->getJson('/registro?Marca=1')->assertExactJson([
            ['ModeloID' => 1, 'nombre' => 'Corolla'],
        ]);
    }

    public function test_los_formularios_indican_que_su_accion_esta_pendiente(): void
    {
        $this->post(route('vehiculos.store'))->assertStatus(501);
        $this->post(route('compras.store'))->assertStatus(501);
    }
}
