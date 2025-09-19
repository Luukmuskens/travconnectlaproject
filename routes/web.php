<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ShowcaseController;

Route::get('/', function () {
    return view('home');
});


Route::get('/showcase', [ShowcaseController::class, 'edit']);
Route::get('/showcase/view', [ShowcaseController::class, 'view'])->name('showcase.view');
Route::post('/showcase', [ShowcaseController::class, 'store']);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');