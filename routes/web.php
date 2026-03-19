<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('form');
});

Route::post('/show', function (Request $request) {
    return view('show', [
        'name' => $request->name,
        'phone' => $request->phone,
        'address' => $request->address,
        'email' => $request->email,
        'marital_status' => $request->marital_status,
    ]);
});