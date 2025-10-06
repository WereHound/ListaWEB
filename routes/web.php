<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\TheController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/Form1to4and12', [TheController::class, "Form1to4and12View"]);
Route::post('/Form1to4and12', [TheController::class, "Form1to4and12"]);

Route::get('/Form5', [TheController::class, "Form5View"]);
Route::post('/Form5', [TheController::class, "Form5"]);

Route::get('/Form6to7', [TheController::class, "Form6to7View"]);
Route::post('/Form6to7', [TheController::class, "Form6to7"]);

Route::get('/Form8and10', [TheController::class, "Form8and10View"]);
Route::post('/Form8and10', [TheController::class, "Form8and10"]);

Route::get('/Form9and11', [TheController::class, "Form9and11View"]);
Route::post('/Form9and11', [TheController::class, "Form9and11"]);

Route::get('/Form13to14', [TheController::class, "Form13to14View"]);
Route::post('/Form13to14', [TheController::class, "Form13to14"]);

Route::get('/Form15', [TheController::class, "Form15View"]);
Route::post('/Form15', [TheController::class, "Form15"]);

Route::get('/Form16', [TheController::class, "Form16View"]);
Route::post('/Form16', [TheController::class, "Form16"]);

Route::get('/Form17to18', [TheController::class, "Form17to18View"]);
Route::post('/Form17to18', [TheController::class, "Form17to18"]);

Route::get('/Form19', [TheController::class, "Form19View"]);
Route::post('/Form19', [TheController::class, "Form19"]);

Route::get('/Form20', [TheController::class, "Form20View"]);
Route::post('/Form20', [TheController::class, "Form20"]);
