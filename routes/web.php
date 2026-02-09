<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/map', function () { return view('map'); })->middleware('auth')->name('map');

