<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;

Route::get('/', function () {
    return view('welcome');
});
