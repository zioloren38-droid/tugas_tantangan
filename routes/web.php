<?php

use App\Http\Controllers\MajorController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('jamtangan');
});

Route::resource('students', App\Http\Controllers\StudentController::class);
Route::resource('jurusan', App\Http\Controllers\JurusanController::class);
