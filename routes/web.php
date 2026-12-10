<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Pagination\LengthAwarePaginator;


// datos falsos para ver el diseño de las tarjetas
Route::get('/', function () {
    // Simul
    $marcas = collect([
        (object)['MarcaID' => 1, 'Nombre' => 'Toyota'],
        (object)['MarcaID' => 2, 'Nombre' => 'Honda'],
    ]);

    // Simulamos 2 vehículos publicados con la misma estructura de tus tablas
    $items = collect([
        (object)[
            'PublicacionID' => 1,
            'VehiculoID' => 10,
            'Titulo' => 'Toyota Corolla SE 2022 Certificado',
            'PrecioPublicado' => 320000.00,
            'Estado' => 'activa',
            'vehiculo' => (object)[
                'Anio' => 2022,
                'Kilometraje' => 34500,
                'Transmision' => 'automatica',
                'Combustible' => 'gasolina',
                'imagenes' => collect([]), // Vacío para que muestre la imagen placeholder
                'modelo' => (object)[
                    'Nombre' => 'Corolla',
                    'marca' => (object)['Nombre' => 'Toyota']
                ]
            ]
        ],
        (object)[
            'PublicacionID' => 2,
            'VehiculoID' => 11,
            'Titulo' => 'Honda Civic Touring 2021 Impecable',
            'PrecioPublicado' => 385000.00,
            'Estado' => 'activa',
            'vehiculo' => (object)[
                'Anio' => 2021,
                'Kilometraje' => 41000,
                'Transmision' => 'automatica',
                'Combustible' => 'gasolina',
                'imagenes' => collect([]),
                'modelo' => (object)[
                    'Nombre' => 'Civic',
                    'marca' => (object)['Nombre' => 'Honda']
                ]
            ]
        ]
    ]);

    //Paginador simulado para que funcione {{ $publicaciones->total() }} y {{ $publicaciones->links() }}
    $publicaciones = new LengthAwarePaginator($items, $items->count(), 12, 1, [
        'path' => request()->url(),
    ]);

    return view('catalogo.inderx', compact('publicaciones', 'marcas'));
})->name('catalogo.index');


// 2. Detalle del Vehículo (Vista 3)
Route::get('/vehiculos/{publicacion}', function ($id) {
    $publicacion = (object)[
        'PublicacionID' => $id,
        'VehiculoID' => 10,
        'Titulo' => 'Toyota Corolla SE 2022 Certificado',
        'Descripcion' => 'Auto en excelentes condiciones, único dueño, servicios de agencia al día.',
        'PrecioPublicado' => 320000.00,
        'Estado' => 'activa',
        'vehiculo' => (object)[
            'VendedorID' => 99,
            'Anio' => 2022,
            'Kilometraje' => 34500,
            'Transmision' => 'automatica',
            'Combustible' => 'gasolina',
            'Color' => 'Blanco',
            'VIN' => '1NXBR32E85Z123456',
            'Descripcion' => 'Descripción base del vehículo.',
            'imagenes' => collect([]),
            'modelo' => (object)[
                'Nombre' => 'Corolla',
                'marca' => (object)['Nombre' => 'Toyota']
            ],
            'vendedor' => (object)[
                'Nombre' => 'Carlos',
                'Apellidos' => 'Mendoza',
                'FechaRegistro' => now()->subMonths(4)
            ],
            'inspecciones' => collect([
                (object)[
                    'Resultado' => 'aprobado',
                    'KilometrajeInspeccion' => 34500,
                    'Observaciones' => 'Motor, frenos y suspensión al 100%.',
                    'certificado' => (object)[
                        'Codigo' => 'CERT-2026-00010',
                        'FechaVencimiento' => '2027-05-01',
                        'DocumentoURL' => null
                    ],
                    'mecanico' => (object)[
                        'NumeroCertificacion' => 'ASE-88412',
                        'usuario' => (object)['Nombre' => 'Roberto', 'Apellidos' => 'Gómez']
                    ]
                ]
            ])
        ]
    ];
    $esFavorito = false;

    return view('catalogo.show', compact('publicacion', 'esFavorito'));
})->name('catalogo.show');

/* rutas rediseñadas para un mejor control de versiones
   version primaria de desarrollo backend
 */

<<<<<<< HEAD
Route::get('/si', function (){
    return redirect()->route('catalogo.index');
});

Route::get('/catalogo', function (){
    return view('catalogo.inderx');
})->name('catalogo.index');

=======
>>>>>>> 279194a0c0c7a914b5652bcdab35b360dd62f198

// 3. Rutas "comodín" para que el Navbar (app.blade.php) no marque error de ruta no definida
Route::get('/login', fn() => 'Aquí va tu vista de Login')->name('login');
Route::get('/register', fn() => 'Aquí va tu vista de Registro')->name('register');
Route::post('/logout', fn() => redirect()->route('catalogo.index'))->name('logout');
Route::get('/favoritos', fn() => 'Vista de Favoritos')->name('favoritos.index');
Route::post('/favoritos/{vehiculo}', fn() => back())->name('favoritos.toggle');
Route::get('/mis-compras', fn() => 'Vista de Mis Compras')->name('compras.index');
Route::get('/comprar/{publicacion}', fn() => 'Vista de Checkout')->name('compras.create');
Route::get('/mis-vehiculos', fn() => 'Panel Vendedor')->name('vehiculos.index');
Route::get('/taller/inspecciones', fn() => 'Panel Mecánico')->name('inspecciones.index');
Route::get('/admin/catalogos', fn() => 'Panel Admin')->name('admin.catalogos');




