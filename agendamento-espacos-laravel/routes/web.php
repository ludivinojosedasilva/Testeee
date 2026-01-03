<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpaceController;

Route::get('/', fn() => view('welcome'));
Route::get('/spaces', [SpaceController::class,'index']);
