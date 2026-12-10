<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;

class DatosVistaPrevia
{
    public static function publicacion(int $id): object
    {
        $publicacion = self::publicaciones()->firstWhere('PublicacionID', $id);
        abort_if($publicacion === null, 404);

        return $publicacion;
    }

    public static function vehiculo(int $id): object
    {
        $vehiculo = self::autos()->firstWhere('VehiculoID', $id);
        abort_if($vehiculo === null, 404);

        return $vehiculo;
    }

    public static function marcas(): Collection
    {
        return collect([
            (object) [
                'MarcaID' => 1,
                'Nombre' => 'Toyota',
                'modelos' => [(object) ['ModeloID' => 1, 'Nombre' => 'Corolla']],
            ],
            (object) [
                'MarcaID' => 2,
                'Nombre' => 'Honda',
                'modelos' => [(object) ['ModeloID' => 2, 'Nombre' => 'Civic']],
            ],
        ]);
    }

    public static function autos(): Collection
    {
        $marcas = self::marcas();
        $ejemplos = [
            ['VehiculoID' => 10, 'MarcaID' => 1, 'Anio' => 2022, 'Kilometraje' => 34500, 'Precio' => 320000, 'Estado' => 'publicado', 'PublicacionID' => 1],
            ['VehiculoID' => 11, 'MarcaID' => 2, 'Anio' => 2021, 'Kilometraje' => 41000, 'Precio' => 385000, 'Estado' => 'publicado', 'PublicacionID' => 2],
            ['VehiculoID' => 12, 'MarcaID' => 1, 'Anio' => 2020, 'Kilometraje' => 56000, 'Precio' => 280000, 'Estado' => 'aprobado', 'PublicacionID' => null],
        ];

        $inspeccion = (object) [
            'Resultado' => 'aprobado',
            'KilometrajeInspeccion' => 34500,
            'Observaciones' => 'Motor, frenos y suspensión al 100%.',
            'certificado' => (object) [
                'Codigo' => 'CERT-2026-00010',
                'FechaVencimiento' => '2027-05-01',
                'DocumentoURL' => null,
            ],
            'mecanico' => (object) [
                'NumeroCertificacion' => 'ASE-88412',
                'usuario' => (object) ['Nombre' => 'Roberto', 'Apellidos' => 'Gómez'],
            ],
        ];

        return collect($ejemplos)->map(function (array $datos) use ($marcas, $inspeccion): object {
            $marca = $marcas->firstWhere('MarcaID', $datos['MarcaID']);
            $publicacionId = $datos['PublicacionID'];

            return (object) ($datos + [
                'VendedorID' => 99,
                'Transmision' => 'automatica',
                'Combustible' => 'gasolina',
                'Color' => 'Blanco',
                'VIN' => null,
                'Descripcion' => 'Vehículo de ejemplo para revisar las vistas.',
                'modelo' => (object) ['Nombre' => $marca->modelos[0]->Nombre, 'marca' => $marca],
                'imagenes' => collect(),
                'inspecciones' => $publicacionId === 1 ? collect([$inspeccion]) : collect(),
                'publicaciones' => $publicacionId ? collect([(object) ['PublicacionID' => $publicacionId]]) : collect(),
                'vendedor' => (object) ['Nombre' => 'Carlos', 'Apellidos' => 'Mendoza', 'FechaRegistro' => now()->subMonths(4)],
            ]);
        });
    }

    private static function publicaciones(): Collection
    {
        return self::autos()->whereNotNull('PublicacionID')->map(fn (object $vehiculo): object => (object) [
            'PublicacionID' => $vehiculo->PublicacionID,
            'VehiculoID' => $vehiculo->VehiculoID,
            'Titulo' => $vehiculo->modelo->marca->Nombre.' '.$vehiculo->modelo->Nombre.' '.$vehiculo->Anio,
            'Descripcion' => $vehiculo->Descripcion,
            'PrecioPublicado' => $vehiculo->Precio,
            'Estado' => 'activa',
            'vehiculo' => $vehiculo,
        ]);
    }
}
