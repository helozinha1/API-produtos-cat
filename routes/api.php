<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProdutoController;

Route::apiResource('categorias', CategoriaController::class);
Route::apiResource('produtos', ProdutoController::class);