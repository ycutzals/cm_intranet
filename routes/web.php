<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLADORES
|--------------------------------------------------------------------------
*/

// Públicos
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PuntoServicioController;
use App\Http\Controllers\MultimediaController;
use App\Http\Controllers\AuthController;

// Admin
use App\Http\Controllers\Admin\DirectorioController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\SubmenuController;
use App\Http\Controllers\Admin\AgenciaController;
use App\Http\Controllers\Admin\PuestoController;
use App\Http\Controllers\MultimediaAdminController;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\NoticiaAdminController;

// 🔥 Alias para evitar conflicto
use App\Http\Controllers\Admin\PuntoServicioController as AdminPuntoServicioController;


/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (USUARIO)
|--------------------------------------------------------------------------
*/

Route::get('/', [InicioController::class, 'index']);

Route::get('/operativo', fn() => view('operativo.operativo'));
Route::get('/administrativo', fn() => view('administrativo.administrativo'));
Route::get('/gestiones', fn() => view('gestiones.gestiones'));

// Puntos de servicio (usuario)
Route::get('/puntos-servicio', [PuntoServicioController::class, 'index'])
    ->name('puntos-servicio.index');

// Directorio
Route::get('/directorio', [DirectorioController::class, 'index']);

// Multimedia
Route::get('/multimedia', [MultimediaController::class, 'index'])
    ->name('multimedia.usuario');


/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'autenticar']);
Route::get('/logout', [AuthController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| ADMIN 🔐
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', fn() => view('admin.dashboard'))->name('dashboard');

    // MENUS
    Route::resource('menus', MenuController::class)->except(['show']);

    // SUBMENUS
    Route::resource('submenus', SubmenuController::class)->except(['show']);

    // DIRECTORIO
    Route::get('directorio', [DirectorioController::class, 'admin'])->name('directorio.index');
    Route::post('directorio', [DirectorioController::class, 'store'])->name('directorio.store');
    Route::put('directorio/{id}', [DirectorioController::class, 'update'])->name('directorio.update');
    Route::delete('directorio/{id}', [DirectorioController::class, 'destroy'])->name('directorio.destroy');

    // AGENCIAS
    Route::resource('agencias', AgenciaController::class)->except(['show']);

    // PUESTOS
    Route::resource('puestos', PuestoController::class)->except(['show']);

    // ACTIVIDADES
    Route::resource('actividades', ActividadController::class);

    // MULTIMEDIA
    Route::resource('multimedia', MultimediaAdminController::class);

    // NOTICIAS
    Route::resource('noticias', NoticiaAdminController::class)->except(['show']);

    // ✅ PUNTOS DE SERVICIO (ADMIN)
    Route::resource('puntos-servicio', AdminPuntoServicioController::class);

});


/*
|--------------------------------------------------------------------------
| UTILIDADES
|--------------------------------------------------------------------------
*/




Route::get('/hash', function () {
    return bcrypt('copecom13');
});
