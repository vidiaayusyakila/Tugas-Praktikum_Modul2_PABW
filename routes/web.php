<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\StudentController;

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/form', [DataController::class, 'form']);
Route::post('/proses', [DataController::class, 'proses']);

Route::get('/', function () {
    return view('welcome');
});

Route ::get('/hello', function(){
return 'hello, Vidia' ;
});


Route ::get('/user/{name}', function($name){
return "Nama Saya $name" ;
});

Route ::get('/greet/{name?}', function($name ='guest'){
return "halo, $name" ;
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/about', function(){
return view ('about', ['name' => 'Vidia ayu syakila']) ;
});

Route::get('/home', function(){
return 'halo, Ini adalah halaman home';
})->name('home.page');
