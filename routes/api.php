<?php 
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\TransacaoController;

    Route::post('/deposito', [TransacaoController::class, 'deposito']);
    Route::post('/saque', [TransacaoController::class, 'saque']);
    Route::get('/saldo', [TransacaoController::class, 'saldo']);
