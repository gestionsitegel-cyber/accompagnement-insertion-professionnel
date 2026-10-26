
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::view('/guide-du-beneficiaire', 'pages.guide')
    ->name('guide');

Route::view('/nos-accompagnements', 'pages.accompagnements')
    ->name('accompagnements');
