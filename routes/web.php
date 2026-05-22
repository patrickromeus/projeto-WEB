<?php

use App\Http\Controllers\ApicartasController;
use App\Http\Controllers\CartasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('/cartas')->group(function () {

    Route::get('/', [CartasController::class, 'index'])->name('cartas.index');

    Route::get('/inserir', [CartasController::class, 'inserir'])->name('cartas.inserir');
     Route::post('/gravar',[CartasController::class, 'gravar'])->name('cartas.gravar');

    // novo campo para editar carta 
 Route::get ('/editar/{carta}', [CartasController::class, 'editar'])->name('cartas.editar');
 Route::put ('/atualizar/{carta}', [CartasController::class, 'atualizar'])->name('cartas.atualizar');

  // para excluir routa
 Route::get ('/excluir/{carta}', [CartasController::class, 'excluir'])->name('cartas.excluir');
 Route::delete ('/deletar/{carta}', [CartasController::class, 'deletar'])->name('cartas.deletar');

});
 Route::prefix('/api/cartas')->group(function(){
      Route::get('/', [ApicartasController::class, 'index']);
      Route::get('/{carta}', [ApicartasController::class, 'show']); 
      Route::post('/', [ApicartasController::class, 'store']);
});

