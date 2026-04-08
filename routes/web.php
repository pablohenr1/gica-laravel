<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OcorrenciaController;
use App\Http\Controllers\SSController;
use App\Http\Controllers\OSController;

/*
|--------------------------------------------------------------------------
| HUB CENTRAL (Tela de Testes)
|--------------------------------------------------------------------------
*/

// Agora, ao abrir o site, ele vai direto para o HUB
Route::get('/', function () {
    return view('hub');
})->name('hub');

/*
|--------------------------------------------------------------------------
| ROTAS DOS FORMULÁRIOS (Sem proteção de login para homologação)
|--------------------------------------------------------------------------
*/

// 1. OCORRÊNCIA
Route::get('/ocorrencia', [OcorrenciaController::class, 'index'])->name('ocorrencia.index');
Route::post('/ocorrencia/salvar', [OcorrenciaController::class, 'store'])->name('ocorrencia.store');

// 2. SOLICITAÇÃO DE SERVIÇO (S.S)
Route::get('/controle-ss', [SSController::class, 'index'])->name('ss.index');
Route::post('/controle-ss/salvar', [SSController::class, 'store'])->name('ss.store');

// 3. ORDEM DE SERVIÇO (O.S)
Route::get('/ordem-servico', [OSController::class, 'index'])->name('os.index');
Route::post('/ordem-servico/salvar', [OSController::class, 'salvar'])->name('os.store');

/*
|--------------------------------------------------------------------------
| ROTAS AUXILIARES (Login/Logout deixadas aqui para uso futuro)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/entrar', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', function () {
    session()->forget('usuario');
    return redirect()->route('hub');
})->name('logout');