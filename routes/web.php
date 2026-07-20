<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('departments', function () {
    return view('departments');
})->name('departments');

Route::get('faculty', function () {
    return view('faculty');
})->name('faculty');

Route::get('courses', function () {
    return view('courses');
})->name('courses');

