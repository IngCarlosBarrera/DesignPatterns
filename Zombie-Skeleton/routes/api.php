<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;

route::get('test', function () {
    return response()->json(['pong' => true]);
});

Route::post('/characters', [CharacterController::class, 'store']);
Route::get('/characters',[CharacterController::class,'index']);
Route::get('/characters/attack/{level}',[CharacterController::class,'getAttackByLevel']);
Route::get('/characters/speed_attack/{level}',[CharacterController::class,'getSpeedAttackbyLevel']);