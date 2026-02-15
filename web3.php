<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('form');
});

Route::post('/submit', function (Request $request) {
    Log::info('Form Data:', $request->all());
    return redirect('/confirmation');
});

Route::get('/confirmation', function () {
    return view('confirmation');
});