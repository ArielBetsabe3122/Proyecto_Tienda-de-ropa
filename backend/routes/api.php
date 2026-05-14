<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Tienda de Ropa
|--------------------------------------------------------------------------
| Rutas de la API. Las rutas que requieren login usan el middleware
| 'auth:sanctum' (token en el header Authorization: Bearer ...)
|--------------------------------------------------------------------------
*/

// =============================================
// RUTAS PUBLICAS (sin autenticacion)
// =============================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// =============================================
// RUTAS PROTEGIDAS (requieren token)
// =============================================

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Aqui van las rutas protegidas que agregues despues, por ejemplo:
    // Route::apiResource('productos', ProductoController::class);
    // Route::apiResource('pedidos', PedidoController::class);
});
