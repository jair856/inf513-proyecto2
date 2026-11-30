<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí puedes registrar las rutas web para tu nueva aplicación.
|
*/

Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api(/|$)).*$');
