<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Test route para siguraduhin gumagana ang API
Route::middleware('api')->get('/ping', function () {
    return response()->json(['message' => 'API is working']);
});
