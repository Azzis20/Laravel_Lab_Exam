<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogController;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[BlogController::class,'index']);
Route::resource('blogs',BlogController::class);

