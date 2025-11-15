<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Dashboard principal
use App\Http\Controllers\DashboardController;
Route::get('/panel', [DashboardController::class, 'index'])->name('panel.principal');

// Rutas de autenticación en español
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ClientController;

// Inicio de sesión
Route::get('/iniciar-sesion', [LoginController::class, 'showLoginForm'])->name('iniciar-sesion.form');
Route::post('/iniciar-sesion', [LoginController::class, 'login'])->name('iniciar-sesion.login');
Route::post('/cerrar-sesion', [LoginController::class, 'logout'])->name('cerrar-sesion');

// Registro
Route::get('/registrarse', [RegisterController::class, 'showRegistrationForm'])->name('registrarse.form');
Route::post('/registrarse', [RegisterController::class, 'register'])->name('registrarse.registrar');

// Rutas para clientes (requieren autenticación)
Route::middleware('auth')->group(function () {
    Route::get('/clientes/registrar', [ClientController::class, 'create'])->name('clientes.registrar.form');
    Route::post('/clientes/registrar', [ClientController::class, 'store'])->name('clientes.registrar.store');
    // Listado y edición de clientes
    Route::get('/clientes', [ClientController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/{client}/editar', [ClientController::class, 'edit'])->name('clientes.editar.form');
    Route::put('/clientes/{client}', [ClientController::class, 'update'])->name('clientes.editar.update');
    Route::delete('/clientes/{client}', [ClientController::class, 'destroy'])->name('clientes.eliminar');
    // Apuestas
    Route::get('/apuestas/registrar', [App\Http\Controllers\BetController::class, 'create'])->name('apuestas.registrar.form');
    Route::post('/apuestas/registrar', [App\Http\Controllers\BetController::class, 'store'])->name('apuestas.registrar.store');
    // Ventas, Reportes y Ganadores (demos)
    Route::get('/ventas', [App\Http\Controllers\SalesController::class, 'index'])->name('ventas.index');
    Route::post('/ventas', [App\Http\Controllers\SalesController::class, 'store'])->name('ventas.store');
    Route::get('/reportes', [App\Http\Controllers\ReportsController::class, 'index'])->name('reportes.index');
    Route::get('/ganadores', [App\Http\Controllers\WinnersController::class, 'index'])->name('ganadores.index');
    Route::post('/ganadores', [App\Http\Controllers\WinnersController::class, 'store'])->name('ganadores.store');
});

// Confirmación de contraseña (reingreso de contraseña para acciones sensibles)
Route::get('/confirmar-contrasena', [ConfirmPasswordController::class, 'showConfirmForm'])->name('confirmar-contrasena.form');
Route::post('/confirmar-contrasena', [ConfirmPasswordController::class, 'confirm'])->name('confirmar-contrasena');

// Recuperación de contraseña
Route::get('/recuperar-contrasena', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('recuperar-contrasena.form');
Route::post('/recuperar-contrasena', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('recuperar-contrasena.enviar');

// Formulario para restablecer contraseña (viene con token)
Route::get('/restablecer-contrasena/{token}', [ResetPasswordController::class, 'showResetForm'])->name('restablecer-contrasena.form');
Route::post('/restablecer-contrasena', [ResetPasswordController::class, 'reset'])->name('restablecer-contrasena');
