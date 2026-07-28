<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\ConsultasController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Models\Category;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/Options/create',[OptionController::class,'create']);
Route::post('/Options/store',[OptionController::class,'store'])->name('Options.store');

Route::get('/Categories/create',[CategoryController::class,'create']);
Route::post('/Categories/store',[CategoryController::class,'store'])->name('Categories.store');

Route::get('/Customers/create',[CustomerController::class,'create']);
Route::post('/Customers/store',[CustomerController::class,'store'])->name('Customers.store');




Route::get('/consulta1', [ConsultasController::class, 'consulta1']);
Route::get('/consulta2', [ConsultasController::class, 'consulta2']);
Route::get('/consulta3', [ConsultasController::class, 'consulta3']);
Route::get('/consulta4', [ConsultasController::class, 'consulta4']);