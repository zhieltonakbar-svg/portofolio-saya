<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
Route::view('/home', 'home');

Route::view('/about', 'about');
Route::view('/education', 'education');
Route::view('/organization', 'organization');
Route::view('/skills', 'skills');
Route::view('/projects', 'projects');
Route::view('/contact', 'contact');