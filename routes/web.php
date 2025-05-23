<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


  Route::get('dashboard', 'App\Http\Controllers\DashboardController@index');
  
    Route::get('researchers', 'App\Http\Controllers\ResearcherController@index');

