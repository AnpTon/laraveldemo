<?php

use App\Http\Controllers\POSTController;

Route::resource('posts', POSTController::class);
Route::get('/', function () {
    return view('/posts/index');
});
