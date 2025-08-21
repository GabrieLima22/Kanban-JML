<?php

use Illuminate\Support\Facades\Route;

// Controllers do domínio
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\ListaController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\MensagemController;
use App\Http\Controllers\AnexoController;
use App\Http\Controllers\ProjetoMembroController;

// Auth (token)
use App\Http\Controllers\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| Rotas de API (prefix /api automaticamente)
|--------------------------------------------------------------------------
| Aqui é tudo por token (Bearer) usando Sanctum.
*/

// Login por token (público)
Route::post('/login-token', [AuthController::class, 'loginToken']);

// Rotas protegidas por token
Route::middleware('auth:sanctum')->group(function () {

    // Sessão via token
    Route::post('/logout-token', [AuthController::class, 'logoutToken']);
    Route::get('/me', [AuthController::class, 'me']);

    // ----------------- PROJETOS -----------------
    Route::get('/projetos', [ProjetoController::class, 'index']);
    Route::get('/projetos/{projeto}', [ProjetoController::class, 'show']);
    Route::post('/projetos', [ProjetoController::class, 'store']);
    Route::put('/projetos/{projeto}', [ProjetoController::class, 'update']);
    Route::delete('/projetos/{projeto}', [ProjetoController::class, 'destroy']);

    Route::patch('/projetos/{projeto}/favoritar',   [ProjetoController::class, 'toggleFavorito']);
    Route::patch('/projetos/{projeto}/arquivar',    [ProjetoController::class, 'arquivar']);
    Route::patch('/projetos/{projeto}/desarquivar', [ProjetoController::class, 'desarquivar']);
    Route::patch('/projetos/{projeto}/nome',        [ProjetoController::class, 'updateNome']);
    Route::patch('/projetos/{projeto}/descricao',   [ProjetoController::class, 'updateDescricao']);
    Route::post('/projetos/{projeto}/capa',         [ProjetoController::class, 'updateCapa']);

    // ----------------- LISTAS (KANBAN) -----------------
    Route::post('/listas', [ListaController::class, 'store']);
    Route::put('/listas/{id}', [ListaController::class, 'update']);
    Route::delete('/listas/{id}', [ListaController::class, 'destroy']);

    // ----------------- CARDS -----------------
    Route::post('/cards', [CardController::class, 'store']);
    Route::put('/cards/{id}', [CardController::class, 'update']);
    Route::delete('/cards/{id}', [CardController::class, 'destroy']);
    Route::post('/cards/{card}/mover', [CardController::class, 'mover']);

    // ----------------- MENSAGENS -----------------
    Route::get('/cards/{card}/mensagens', [MensagemController::class, 'index']);
    Route::post('/cards/{card}/mensagens', [MensagemController::class, 'store']);

    // ----------------- CHECKLIST -----------------
    Route::get('/cards/{card}/checklist', [ChecklistController::class, 'index']);
    Route::post('/cards/{card}/checklist', [ChecklistController::class, 'store']);
    Route::put('/checklist/{item}', [ChecklistController::class, 'update']);
    Route::delete('/checklist/{item}', [ChecklistController::class, 'destroy']);

    // ----------------- ANEXOS -----------------
    Route::get('/cards/{card}/anexos', [AnexoController::class, 'index']);
    Route::post('/cards/{card}/anexos', [AnexoController::class, 'store']);
    Route::delete('/anexos/{anexo}', [AnexoController::class, 'destroy']);

    // ----------------- MEMBROS -----------------
    Route::get('/projetos/{projeto}/membros', [ProjetoMembroController::class, 'index']);
    Route::post('/projetos/{projeto}/membros', [ProjetoMembroController::class, 'store']);
    Route::put('/projetos/{projeto}/membros/{membro}', [ProjetoMembroController::class, 'update']);
    Route::delete('/projetos/{projeto}/membros/{membro}', [ProjetoMembroController::class, 'destroy']);
});
