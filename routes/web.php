<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;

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
//sql route controller
use App\Http\Controllers\DBController;



use App\Http\Controllers\UserController;
Route::get('/', function () {
    return view('home');
});
Route::get('/user',[UserController::class,'getUser']);
Route::get('/welcome', function () {
    return view('welcome');
});

//form routing
Route::view('form','form');
//this addUser and form action should be same
Route::post('addUser',[UserController::class,'addUser']);

//form2 routing
Route::view('form2','form2');
////////////action//////controller//////class//method of controller
Route::post('addUser2',[FormController::class,'addUser2']);


//sql connection:
Route::get('user',[DBController::class,'user']);