<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::livewire('/boards', 'pages::board.index')->name('boards.index');
Route::livewire('/boards/{id}', 'pages::board.show')->name('boards.show');
