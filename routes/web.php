<?php

use App\Http\Controllers\UserForm;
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

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/',function(){
//     return "Ajit , This is my name ";
// });
// Route::get('/', function (){
//     return view('ajit');
// });
Route::view('/user-form','user-form');
Route::post('/user-form',[UserForm::class,'userForm']);