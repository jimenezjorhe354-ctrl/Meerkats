<?php

use App\Http\Controllers\MeerkatsController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');
Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/contacto', 'contacto')->name('contacto');
Route::get('/zonas', function () {
    $zonas = \Illuminate\Support\Facades\DB::table('zonas')
        ->select('nombre_zona', 'precio_base')
        ->orderBy('nombre_zona')
        ->get();

    return view('zonas', ['zonas' => $zonas]);
})->name('zonas');
 
Route::get('/login', [MeerkatsController::class, 'loginForm'])->name('login');
Route::post('/login', [MeerkatsController::class, 'login'])->middleware('throttle:5,1');
Route::post('/salir', [MeerkatsController::class, 'logout'])->name('salir')->middleware('auth');
Route::get('/solicitud', [MeerkatsController::class, 'form'])->name('solicitud')->middleware('auth');
Route::post('/solicitud', [MeerkatsController::class, 'store'])->middleware(['auth', 'throttle:10,1']);
