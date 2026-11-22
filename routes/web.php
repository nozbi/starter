<?php

use App\App;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthMiddleware;

Route::redirect('/two-factor', '/login')->name('two-factor');
Route::redirect('/password', '/login')->name('password');
Route::middleware([AuthMiddleware::class])->group(function () 
{
    new App();
});