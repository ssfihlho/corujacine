<?php

use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    return view('paginas/index');
});*/

Route::GET('/', [App\Http\Controllers\CadastroClienteController::class, 'index']);
Route::GET('/cadastrar', [App\Http\Controllers\CadastroClienteController::class, 'telaCadastroCliente']);
Route::GET('/cadastrar/salvar',[App\Http\Controllers\CadastroClienteController::class, 'cadastrar'])->name('cadastrar/salvar');
Route::GET('/consultar', [App\Http\Controllers\CadastroClienteController::class, 'consultar'])->name('consultar');
