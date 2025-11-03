<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::posts.list-post')->name('posts.list');
Route::livewire('/posts', 'pages::posts.show')->name('posts.show');
