<?php

use App\Http\Controllers\RevolucaoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RevolucaoController::class, 'inicio'])->name('inicio');
Route::get('/contexto', [RevolucaoController::class, 'contexto'])->name('contexto');
Route::get('/causas', [RevolucaoController::class, 'causas'])->name('causas');
Route::get('/acontecimentos', [RevolucaoController::class, 'acontecimentos'])->name('acontecimentos');
Route::get('/personagens', [RevolucaoController::class, 'personagens'])->name('personagens');
Route::get('/ideais', [RevolucaoController::class, 'ideais'])->name('ideais');
Route::get('/consequencias', [RevolucaoController::class, 'consequencias'])->name('consequencias');
Route::get('/curiosidades', [RevolucaoController::class, 'curiosidades'])->name('curiosidades');
Route::get('/linha-do-tempo', [RevolucaoController::class, 'linhaTempo'])->name('linha_tempo');
