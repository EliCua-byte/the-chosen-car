<?php

use App\Http\Controllers\VistaPreviaController;
use Illuminate\Support\Facades\Route;

Route::view('/inicio', 'inicio');
Route::view('/taller/inspecciones', 'mecanico.inspecciones.index')->name('inspecciones.index');
Route::get('/mis-compras', fn () => to_route('compras.show', ['compra' => 1]))->name('compras.index');

Route::controller(VistaPreviaController::class)->group(function (): void {
    Route::get('/', 'catalogo')->name('catalogo.index');
    Route::get('/vehiculos', 'vehiculos');
    Route::get('/vehiculos/{publicacion}', 'detalle')->whereNumber('publicacion')->name('catalogo.show');
    Route::get('/buscar', 'buscar');
    Route::get('/registro', 'registro');

    Route::get('/mis-vehiculos', 'misVehiculos')->name('vehiculos.index');
    Route::get('/mis-vehiculos/crear', 'crearVehiculo')->name('vehiculos.create');
    Route::get('/mis-vehiculos/{vehiculo}/publicar', 'crearPublicacion')->whereNumber('vehiculo')->name('publicaciones.create');

    Route::get('/taller/inspecciones/crear/{vehiculo}', 'crearInspeccion')->whereNumber('vehiculo')->name('inspecciones.create');
    Route::get('/taller/reparaciones/{reparacion}/editar', 'editarReparacion')->whereNumber('reparacion')->name('reparaciones.edit');

    Route::get('/comprar/{publicacion}', 'crearCompra')->whereNumber('publicacion')->name('compras.create');
    Route::get('/mis-compras/{compra}', 'mostrarCompra')->whereNumber('compra')->name('compras.show');
    Route::get('/admin/catalogos', 'administrarCatalogos')->name('admin.catalogos');

    // Las rutas con nombre permiten que Blade genere los enlaces y las acciones de los formularios.
    Route::get('/login', 'pendiente')->name('login');
    Route::get('/register', 'pendiente')->name('register');
    Route::post('/logout', 'pendiente')->name('logout');
    Route::get('/favoritos', 'pendiente')->name('favoritos.index');
    Route::post('/favoritos/{vehiculo}', 'pendiente')->name('favoritos.toggle');
    Route::get('/mis-vehiculos/{vehiculo}/editar', 'pendiente')->name('vehiculos.edit');

    Route::post('/registro', 'pendiente');
    Route::post('/mis-vehiculos', 'pendiente')->name('vehiculos.store');
    Route::post('/publicaciones', 'pendiente')->name('publicaciones.store');
    Route::post('/taller/inspecciones', 'pendiente')->name('inspecciones.store');
    Route::put('/taller/reparaciones/{reparacion}', 'pendiente')->name('reparaciones.update');
    Route::post('/mis-compras', 'pendiente')->name('compras.store');
    Route::post('/mis-compras/{compra}/pagos', 'pendiente')->name('pagos.store');
    Route::patch('/admin/pagos/{pago}/aprobar', 'pendiente')->name('admin.pagos.aprobar');
    Route::post('/admin/marcas', 'pendiente')->name('admin.marcas.store');
    Route::post('/admin/modelos', 'pendiente')->name('admin.modelos.store');
    Route::post('/admin/mecanicos', 'pendiente')->name('admin.mecanicos.store');
});
