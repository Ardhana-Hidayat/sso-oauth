<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::get('/oauth/userinfo', function (Request $request) {
    $user = $request->user();

    return response()->json([
        'sub' => (string) $user->id,
        'email' => $user->email,
        'given_name' => explode(' ', $user->name)[0],
        'family_name' => trim(strstr($user->name, ' ')) ?: '',
        'name' => $user->name,
        'role' => $user->role,
    ]);
})->middleware('auth:api');