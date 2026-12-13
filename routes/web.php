<?php
// Path: routes/web.php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LineaBaseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\SeguimientoController;
use App\Http\Controllers\MetasController;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Middleware\CheckRole;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Autenticación (Registro público desactivado por seguridad)
Auth::routes(['register' => false]);

// 2. Corrección error 405 al dar "Atrás" después de Logout
Route::get('/logout', function () {
    return redirect('/login');
});

// 3. Redirección inicial
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// --- GRUPO ADMINISTRATIVO PROTEGIDO ---
// Middleware 'auth': Requiere login.
// Middleware 'PreventBackHistory': Evita volver atrás con el navegador tras logout.
Route::middleware(['auth', PreventBackHistory::class])->prefix('admin')->group(function () {
    
    // --- GENERALES ---
    Route::get('/perfil', [AdminController::class, 'perfil'])->name('perfil');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // --- GESTIÓN DE USUARIOS (Solo Admin) ---
    // Usamos el middleware CheckRole para proteger estas rutas críticas
    Route::middleware([CheckRole::class . ':admin'])->group(function () {
        Route::resource('usuarios', UserController::class)
             ->parameters(['usuarios' => 'usuario']) 
             ->except(['create', 'edit', 'show']);
    });

    // --- MÓDULO INVENTARIO (Excel Libro3) ---
    Route::resource('inventario', InventarioController::class)->except(['create', 'show', 'edit']);
    Route::post('inventario/importar', [InventarioController::class, 'importarExcel'])->name('inventario.importar');

    // --- MÓDULO SEGUIMIENTO Y DESEMPEÑO (NUEVO) ---
    Route::get('/seguimiento', [SeguimientoController::class, 'index'])->name('seguimiento.index');
    Route::post('/seguimiento/update', [SeguimientoController::class, 'update'])->name('seguimiento.update');
    Route::post('/seguimiento/nuevo-anio', [SeguimientoController::class, 'agregarAnio'])->name('seguimiento.anio');

    // --- MÓDULO METAS Y ACCIONES ---
    Route::resource('metas', MetasController::class)->except(['create', 'show', 'edit']);
    Route::post('metas/duplicar', [MetasController::class, 'duplicarAnio'])->name('metas.duplicar');

    // --- MÓDULOS PLACEHOLDER (Para futuras implementaciones) ---
    Route::get('/consumo', [AdminController::class, 'consumo'])->name('consumo'); // Quizás quieras redirigir esto a 'seguimiento' en el futuro
    Route::resource('metas', MetasController::class);
    Route::get('/informes', [AdminController::class, 'informes'])->name('informes');

    // --- MÓDULO LÍNEA BASE ENERGÉTICA ---
    Route::prefix('linea-base')->name('linea_base.')->group(function () {
        // Vistas de Modelos (Visibles para todos los usuarios logueados)
        Route::get('/estatico', [LineaBaseController::class, 'modeloEstatico'])->name('estatico');
        Route::get('/winter', [LineaBaseController::class, 'modeloWinter'])->name('winter');
        Route::get('/analisis', [LineaBaseController::class, 'analisisWinter'])->name('analisis');
        
        // Gestión de Datos (Solo Admin puede modificar la línea base)
        Route::middleware([CheckRole::class . ':admin'])->group(function () {
            Route::get('/datos', [LineaBaseController::class, 'gestionDatos'])->name('datos');
            Route::post('/datos/guardar', [LineaBaseController::class, 'guardarDato'])->name('guardar_dato');
            
            // Rutas para la carga masiva temporal
            Route::post('/datos/temp/guardar', [LineaBaseController::class, 'guardarTempMasivo'])->name('temp.guardar');
            Route::post('/datos/temp/confirmar', [LineaBaseController::class, 'confirmarTemp'])->name('temp.confirmar');
            Route::post('/datos/temp/limpiar', [LineaBaseController::class, 'limpiarTemp'])->name('temp.limpiar');
            Route::delete('/datos/temp/{id}', [LineaBaseController::class, 'eliminarTempItem'])->name('temp.eliminar');
        });
    });
});