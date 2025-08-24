<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard.index');
});

Route::get('/dashboard', function () {
    return view('pages.dashboard.index');
});

Route::get('/users', function () {
    return view('pages.users.index');
});

Route::get('/products', function () {
    return view('pages.products.index');
});


Route::post('/users/create', function () {
    return redirect()->back()->with('success', 'User created successfully!');
})->name('users.store');

