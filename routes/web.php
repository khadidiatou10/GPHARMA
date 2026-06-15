
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/sign-in', [AuthController::class, 'verification'])->name('login');
Route::post('/sign-in', [AuthController::class, 'login']);

Route::middleware('auth')->group(function(){
Route::get('/', function(){
    return view('home');
})->name('dashboard');
Route::get('/logout',[AuthController::class, 'logout'])->name('Deconnexion');
});
