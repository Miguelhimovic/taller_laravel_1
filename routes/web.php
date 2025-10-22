<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\VentaController;

Route::get('/empleados', [EmpleadoController::class, 'index']);
Route::post('/empleados/procesar', [EmpleadoController::class, 'procesar']);
Route::post('/empleados/enviar-correo', [EmpleadoController::class, 'enviarCorreo']);
Route::get('/empleados/generar-pdf', [EmpleadoController::class, 'generarPdf']);

Route::get('/ventas', [VentaController::class, 'index']);
Route::post('/ventas/procesar', [VentaController::class, 'procesar']);
Route::post('/ventas/enviar-correo', [VentaController::class, 'enviarCorreo']);
Route::get('/ventas/generar-pdf', [VentaController::class, 'generarPdf']);

// Rutas para probar cálculos matemáticos
Route::get('/probar-calculos-salarios', [EmpleadoController::class, 'probarCalculosSalarios']);
Route::get('/probar-calculos-ventas', [VentaController::class, 'probarCalculosVentas']);

