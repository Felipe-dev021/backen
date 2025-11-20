<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransacaoController;

Route::get('/', function () {
    return redirect()->route('transacoes.index');
});

Route::resource('transacoes', TransacaoController::class)->parameters([
    'transacoes' => 'transacao'
]);
