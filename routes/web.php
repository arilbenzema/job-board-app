<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\View\Components\HelloWorld::class)->name('welcome');

