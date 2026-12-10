<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SongController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavoriteController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function (){

Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/songs',[SongController::class, 'readAll']);
Route::get('/songs/{id}',[SongController::class, 'readOne']);
Route::post('/songs',[SongController::class, 'store']);
Route::put('/songs/{id}',[SongController::class,'update']);
Route::patch('/songs/{id}/toggle-active',[SongController::class,'toggleActive']);
Route::delete('/songs/{id}',[SongController::class,'delete']);
Route::get('/songs/sort-duration/{order}',[SongController::class,'sortByDuration']);
Route::post('/songs/{id}/files',[SongController::class,'uploadFiles']);

Route::get('/artists',[ArtistController::class, 'readAll']);
Route::get('/artists/{id}',[ArtistController::class, 'readOne']);
Route::post('/artists',[ArtistController::class, 'store']);
Route::put('/artists/{id}',[ArtistController::class, 'update']);
Route::patch('/artists/{id}/toggle-active',[ArtistController::class,'toggleActive']);
Route::delete('/artists/{id}',[ArtistController::class,'delete']);

Route::get('/favorites',[FavoriteController::class, 'readAll']);
Route::post('/favorites',[FavoriteController::class, 'store']);
Route::delete('/favorites/{song_id}',[FavoriteController::class,'delete']);
});
