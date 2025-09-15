<?php

use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\WorkerController;

Route::get('/', [WorkerController::class, 'index']);
Route::post('/store', [WorkerController::class, 'store'])->name('workers.store');
Route::get('/worker/{id}', [WorkerController::class, 'show'])->name('workers.show');

