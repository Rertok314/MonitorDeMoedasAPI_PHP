<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonitorController;

Route::get('/', function () { return redirect('/login'); });

// Rotas públicas (Auth)
Route::match(['get', 'post'], '/login', [MonitorController::class, 'login']);
Route::match(['get', 'post'], '/cadastro', [MonitorController::class, 'cadastrar']);
Route::post('/logout', [MonitorController::class, 'logout']);

// Rotas protegidas (Sistema)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [MonitorController::class, 'dashboard']);
    Route::post('/pesquisar', [MonitorController::class, 'pesquisar']);
});