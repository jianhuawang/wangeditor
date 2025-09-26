<?php

use Encore\Wang\Editor\Http\Controllers\EditorController;
use Illuminate\Support\Facades\Route;

//Route::get('wangeditor', EditorController::class.'@index');
Route::post('wangeditor/uploadImage', EditorController::class.'@uploadImage');
Route::post('wangeditor/uploadVideo', EditorController::class.'@uploadVideo');