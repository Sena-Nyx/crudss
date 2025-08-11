<?php

use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\MembresiaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes(['reset'=>false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route::get('/empleados', function () {
//     return view('empleados.index');
// });

// Route::get('/empleados/create', [EmpleadoController::class, 'create']);

//Empleados
Route::group(['middleware'=>'auth'], function(){
    Route::get('/', [EmpleadoController::class, 'index'])->name('home');
});

Route::resource('empleados', EmpleadoController::class)->middleware('auth');
//Fin empleados

//Membresias
Route::resource('membresias', MembresiaController::class)->middleware('auth');
//Fin membresias

//Productos
Route::resource('productos', ProductoController::class)->middleware('auth');
//Fin productos

//Ventas
Route::resource('ventas', App\Http\Controllers\VentaController::class)->middleware('auth');
//Fin ventas