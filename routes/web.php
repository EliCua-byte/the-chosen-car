<?php

use App\Http\Controllers\AdminCatalogoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\InspeccionController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PublicacionController;
use App\Http\Controllers\ReparacionController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('catalogo.index'));
Route::view('/inicio', 'inicio');

Route::controller(CatalogoController::class)->group(function (): void {
    Route::get('/catalogo', 'index')->name('catalogo.index');
    Route::get('/vehiculos/{publicacion}', 'show')->whereNumber('publicacion')->name('catalogo.show');
});

Route::controller(AuthController::class)->group(function (): void {
    Route::get('/login', 'login')->middleware('guest')->name('login');
    Route::post('/login', 'iniciarSesion')->middleware(['guest', 'throttle:5,1'])->name('login.store');
    Route::get('/register', 'register')->name('register');
    Route::post('/logout', 'logout')->middleware('auth')->name('logout');
});

Route::controller(FavoritoController::class)->group(function (): void {
    Route::get('/favoritos', 'index')->name('favoritos.index');
    Route::post('/favoritos/{vehiculo}', 'toggle')->whereNumber('vehiculo')->name('favoritos.toggle');
});

Route::controller(VehiculoController::class)->group(function (): void {
    Route::get('/vehiculos', 'listado');
    Route::get('/buscar', 'buscar');
    Route::get('/registro', 'registro');
    Route::post('/registro', 'guardarRegistro');

    Route::middleware(['auth', 'can:panel-vendedor'])->group(function (): void {
        Route::get('/mis-vehiculos', 'index')->name('vehiculos.index');
        Route::get('/mis-vehiculos/crear', 'create')->name('vehiculos.create');
        Route::post('/mis-vehiculos', 'store')->name('vehiculos.store');
        Route::get('/mis-vehiculos/{vehiculo}', 'show')->whereNumber('vehiculo')->name('vehiculos.show');
        Route::get('/mis-vehiculos/{vehiculo}/editar', 'edit')->whereNumber('vehiculo')->name('vehiculos.edit');
        Route::put('/mis-vehiculos/{vehiculo}', 'update')->whereNumber('vehiculo')->name('vehiculos.update');
        Route::delete('/mis-vehiculos/{vehiculo}', 'destroy')->whereNumber('vehiculo')->name('vehiculos.destroy');
    });
});

Route::controller(PublicacionController::class)->middleware(['auth', 'can:panel-vendedor'])->group(function (): void {
    Route::get('/mis-vehiculos/{vehiculo}/publicar', 'create')->whereNumber('vehiculo')->name('publicaciones.create');
    Route::post('/publicaciones', 'store')->name('publicaciones.store');
});

Route::controller(InspeccionController::class)->middleware(['auth', 'can:panel-mecanico'])->group(function (): void {
    Route::get('/taller/inspecciones', 'index')->name('inspecciones.index');
    Route::get('/taller/inspecciones/crear/{vehiculo}', 'create')->whereNumber('vehiculo')->name('inspecciones.create');
    Route::post('/taller/inspecciones', 'store')->name('inspecciones.store');
});

Route::controller(ReparacionController::class)->middleware(['auth', 'can:panel-mecanico'])->group(function (): void {
    Route::get('/taller/reparaciones/{reparacion}/editar', 'edit')->whereNumber('reparacion')->name('reparaciones.edit');
    Route::put('/taller/reparaciones/{reparacion}', 'update')->whereNumber('reparacion')->name('reparaciones.update');
});

Route::controller(CompraController::class)->group(function (): void {
    Route::get('/mis-compras', 'index')->name('compras.index');
    Route::get('/mis-compras/{compra}', 'show')->whereNumber('compra')->name('compras.show');
    Route::get('/comprar/{publicacion}', 'create')->whereNumber('publicacion')->name('compras.create');
    Route::get('/vista-previa/comprar/{publicacion}', 'vistaPrevia')->whereNumber('publicacion');
    Route::post('/mis-compras', 'store')->name('compras.store');
});

Route::controller(PagoController::class)->group(function (): void {
    Route::post('/mis-compras/{compra}/pagos', 'store')->whereNumber('compra')->name('pagos.store');
    Route::patch('/admin/pagos/{pago}/aprobar', 'aprobar')->whereNumber('pago')->name('admin.pagos.aprobar');
});

Route::controller(AdminCatalogoController::class)->group(function (): void {
    Route::get('/admin/catalogos', 'index')->name('admin.catalogos');
    Route::post('/admin/marcas', 'storeMarca')->name('admin.marcas.store');
    Route::post('/admin/modelos', 'storeModelo')->name('admin.modelos.store');
    Route::post('/admin/mecanicos', 'storeMecanico')->name('admin.mecanicos.store');
});
