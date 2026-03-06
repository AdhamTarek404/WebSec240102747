<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/even', 'even');
Route::view('/prime', 'prime');
Route::view('/multable', 'multable');