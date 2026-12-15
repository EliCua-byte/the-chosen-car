<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDOException;
use Tests\TestCase;

class ErroresBaseDeDatosTest extends TestCase
{
    public function test_un_fallo_de_conexion_muestra_el_mensaje_aun_con_sesiones_en_la_base(): void
    {
        config([
            'database.connections.sqlite.database' => database_path(Str::uuid().'.sqlite'),
            'session.driver' => 'database',
        ]);
        DB::purge('sqlite');

        $this->get('/catalogo')
            ->assertStatus(503)
            ->assertSee('La base de datos no está disponible en este momento.')
            ->assertDontSee('SQL:')
            ->assertDontSee('does not exist');
    }

    public function test_un_error_de_conexion_mysql_devuelve_503(): void
    {
        DB::connection()->setPdo(function (): never {
            $error = new PDOException('Detalle interno del servidor MySQL');
            $error->errorInfo = ['HY000', 2002, $error->getMessage()];

            throw $error;
        });

        $this->getJson('/catalogo')
            ->assertStatus(503)
            ->assertExactJson(['message' => 'La base de datos no está disponible en este momento.']);
    }

    public function test_una_consulta_fallida_devuelve_500_sin_exponer_el_sql(): void
    {
        DB::purge('sqlite');

        $this->get('/catalogo')
            ->assertStatus(500)
            ->assertSee('No pudimos consultar la información solicitada.')
            ->assertDontSee('SQL:')
            ->assertDontSee('no such table');

        $this->getJson('/catalogo')
            ->assertStatus(500)
            ->assertExactJson(['message' => 'No pudimos consultar la información solicitada.']);
    }
}
