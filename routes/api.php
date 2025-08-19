<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\MensagemController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\AnexoController;

Route::middleware('auth')->group(function () {
    Route::get('/projetos',        [ProjetoController::class, 'index']);
    Route::patch('/projetos/{projeto}/favoritar',   [ProjetoController::class, 'toggleFavorito']);
    Route::patch('/projetos/{projeto}/arquivar',    [ProjetoController::class, 'arquivar']);
    Route::patch('/projetos/{projeto}/desarquivar', [ProjetoController::class, 'desarquivar']);
    Route::patch('/projetos/{projeto}/nome',        [ProjetoController::class, 'updateNome']);
    Route::patch('/projetos/{projeto}/descricao',   [ProjetoController::class, 'updateDescricao']);

    Route::post('/cards', [CardController::class, 'store']);
    Route::put('/cards/{id}', [CardController::class, 'update']);
    Route::delete('/cards/{id}', [CardController::class, 'destroy']);
    Route::post('/cards/{card}/mover', [CardController::class, 'mover']);

    Route::get('/cards/{card}/mensagens', [MensagemController::class, 'index']);
    Route::post('/cards/{card}/mensagens', [MensagemController::class, 'store']);

    Route::get('/cards/{card}/checklist', [ChecklistController::class, 'index']);
    Route::post('/cards/{card}/checklist', [ChecklistController::class, 'store']);
    Route::put('/checklist/{item}', [ChecklistController::class, 'update']);
    Route::delete('/checklist/{item}', [ChecklistController::class, 'destroy']);

    Route::get('/cards/{card}/anexos', [AnexoController::class, 'index']);
    Route::post('/cards/{card}/anexos', [AnexoController::class, 'store']);
    Route::delete('/anexos/{anexo}', [AnexoController::class, 'destroy']);
});
