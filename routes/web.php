<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('overview', [
        'documentationCategories' => config('documentation.categories', []),
    ]);
})->name('overview');
