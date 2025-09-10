<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', fn() => view('auth.login'));
Route::get('/register-choice', fn() => view('auth.register-choice'));
Route::get('/register-teacher', fn() => view('auth.register-teacher'));
Route::get('/register-student', fn() => view('auth.register-student'));
Route::get('/forgot-password', fn() => view('auth.forgot-password'));
