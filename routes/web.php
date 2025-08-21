<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use Inertia\Inertia;

// Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjetoController;
use App\Http\Controllers\ListaController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\MensagemController;

// --- Suas rotas de “API” agora no web.php, usando sessão/CSRF do guard web ---
Route::middleware(['auth'])->prefix('api')->group(function () {
    // Projetos
    Route::get('/projetos', [ProjetoController::class, 'index']);
    Route::get('/projetos/{id}', [ProjetoController::class, 'show']);
    Route::put('/projetos/{id}', [ProjetoController::class, 'update']);
    Route::patch('/projetos/{id}/favoritar', [ProjetoController::class, 'favoritar']);
    Route::patch('/projetos/{id}/arquivar', [ProjetoController::class, 'arquivar']);
    Route::patch('/projetos/{id}/desarquivar', [ProjetoController::class, 'desarquivar']);
    Route::delete('/projetos/{id}', [ProjetoController::class, 'destroy']);
    Route::patch('/projetos/{id}/nome', [ProjetoController::class, 'editarNome']);
 

    // Listas
    Route::post('/listas', [ListaController::class, 'store']);
    Route::put('/listas/{id}', [ListaController::class, 'update']);
    Route::delete('/listas/{id}', [ListaController::class, 'destroy']);

    // Cards
    Route::post('/cards', [CardController::class, 'store']);
    Route::put('/cards/{id}', [CardController::class, 'update']);
    Route::post('/cards/{id}/mover', [CardController::class, 'mover']);
    Route::delete('/cards/{id}', [CardController::class, 'destroy']);

    // Checklist
    Route::get('/cards/{card_id}/checklist', [ChecklistController::class, 'index']);
    Route::post('/cards/{card_id}/checklist', [ChecklistController::class, 'store']);
    Route::put('/checklist/{id}', [ChecklistController::class, 'update']);

    // Mensagens (Chat)
    Route::get('/cards/{card_id}/mensagens', [MensagemController::class, 'index']);
    Route::post('/cards/{card_id}/mensagens', [MensagemController::class, 'store']);
});

// Páginas Inertia
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Perfil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Criação via página (usada pelo Dashboard.vue)
Route::middleware('auth')->post('/projetos', [ProjetoController::class, 'store'])
     ->name('projetos.store');

// >>> NOVA rota para trocar/definir a capa depois
Route::middleware('auth')->post('/projetos/{projeto}/capa', [ProjetoController::class, 'updateCapa'])
     ->name('projetos.updateCapa');
// <<<

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/projetos/{projeto}', [ProjetoController::class, 'pagina'])
        ->name('projetos.pagina');
});
 
