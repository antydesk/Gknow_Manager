<?php

use App\Http\Enum\MediaCollectionEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/temp', function () {
    return \App\Models\Project::query()->first()->getMedia('cover')->first()->getUrl();
});

Route::post('/send', function (Request $request) {
    $user = \App\Models\User::query()->find(12);
    $user->addMedia($request->file)
        ->toMediaCollection(\App\Http\Enum\MediaCollectionEnum::AVATAR->value);
});

Route::get('/go', [\App\Http\Controllers\TicketController::class, 'test']);

Route::get('/test',function (){
    $user = \App\Models\User::query()->first();
    return $user->avatar();
});
