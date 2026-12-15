<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CatalogoDemostracionSeeder extends Seeder
{
    public function run(): void
    {
        $vehiculos = [
            [
                'Marca' => 'Toyota',
                'Modelo' => 'Corolla',
                'VIN' => 'DEMO2022000000001',
                'Anio' => 2022,
                'Kilometraje' => 34500,
                'Transmision' => 'automatica',
                'Combustible' => 'gasolina',
                'Precio' => 295000,
            ],
            [
                'Marca' => 'Honda',
                'Modelo' => 'Civic',
                'VIN' => 'DEMO2021000000002',
                'Anio' => 2021,
                'Kilometraje' => 48200,
                'Transmision' => 'manual',
                'Combustible' => 'gasolina',
                'Precio' => 325000,
            ],
            [
                'Marca' => 'Toyota',
                'Modelo' => 'Prius',
                'VIN' => 'DEMO2023000000003',
                'Anio' => 2023,
                'Kilometraje' => 25900,
                'Transmision' => 'automatica',
                'Combustible' => 'hibrido',
                'Precio' => 419000,
            ],
        ];

        DB::transaction(function () use ($vehiculos): void {
            $correo = 'catalogo-demo@thechosen.test';
            DB::table('roles')->insertOrIgnore(['Nombre' => 'vendedor']);
            DB::table('usuarios')->insertOrIgnore([
                'RolID' => DB::table('roles')->where('Nombre', 'vendedor')->value('RolID'),
                'Nombre' => 'Catálogo',
                'Apellidos' => 'de demostración',
                'Correo' => $correo,
                'PasswordHash' => Hash::make(Str::random(48)),
                'Estado' => 'inactivo',
            ]);
            $vendedorId = DB::table('usuarios')->where('Correo', $correo)->value('UsuarioID');

            foreach ($vehiculos as $vehiculo) {
                DB::table('marcas')->insertOrIgnore(['Nombre' => $vehiculo['Marca']]);
                $marcaId = DB::table('marcas')->where('Nombre', $vehiculo['Marca'])->value('MarcaID');
                $modelo = ['MarcaID' => $marcaId, 'Nombre' => $vehiculo['Modelo']];
                DB::table('modelos')->insertOrIgnore($modelo);
                $modeloId = DB::table('modelos')->where($modelo)->value('ModeloID');

                $nuevo = DB::table('vehiculos')->insertOrIgnore([
                    'VendedorID' => $vendedorId,
                    'ModeloID' => $modeloId,
                    'VIN' => $vehiculo['VIN'],
                    'Anio' => $vehiculo['Anio'],
                    'Kilometraje' => $vehiculo['Kilometraje'],
                    'Transmision' => $vehiculo['Transmision'],
                    'Combustible' => $vehiculo['Combustible'],
                    'Precio' => $vehiculo['Precio'],
                    'Estado' => 'publicado',
                ]);

                if ($nuevo === 1) {
                    DB::table('publicaciones')->insert([
                        'VehiculoID' => DB::table('vehiculos')->where('VIN', $vehiculo['VIN'])->value('VehiculoID'),
                        'Titulo' => "{$vehiculo['Marca']} {$vehiculo['Modelo']} {$vehiculo['Anio']}",
                        'Descripcion' => 'Publicación de demostración del catálogo.',
                        'PrecioPublicado' => $vehiculo['Precio'],
                        'Estado' => 'activa',
                    ]);
                }
            }
        }, attempts: 3);
    }
}
