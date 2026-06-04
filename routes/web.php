<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\GenerateProcedureController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\ProductController;

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::fallback(function () {
    return view('errors/404');
});

Route::get('/', function () {
    return view('home');
});

require __DIR__.'/auth.php';


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    Route::resource('/clients', ClientController::class)->name('clients','*');

    Route::resource('/animals', AnimalController::class)->name('animals','*');

    Route::resource('/products', ProductController::class)->name('products','*');

    Route::resource('/procedures', ProcedureController::class)->name('procedures','*');

    Route::resource('/generate-procedures', GenerateProcedureController::class)->name('generate-procedures','*');

    Route::get('/generate-pdf/{type}', [PdfController::class, 'generate'])->name('generate-pdf');
});


