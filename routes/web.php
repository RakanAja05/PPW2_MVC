<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/uas', function () {
    return view('uas');
});
route::get('/boomo', [App\Http\Controllers\RVB::class, 'boomo']);