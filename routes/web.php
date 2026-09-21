<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'tasks' => [
            'Go to the market',
            'Walk the dog',
            'Feed the dog',
        ],
    ]);
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');
