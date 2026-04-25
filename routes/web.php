<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\studentController;

Route::get('/', function () {
    return view('index');
});


Route::get('about', function () {
    return view('about');
});



Route::get('about', function () {
    return view('about');
});

route::get('student',[Studentcontroller::class,'create']);


// route::view('contact','contact');

Route::post('store-data',[StudentController::class,'store']);

Route::get('show_data',[StudentController::class,'show']);


