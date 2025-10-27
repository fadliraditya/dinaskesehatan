<?php

use App\Http\Controllers\KesehatanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KesehatanControllerController;

Route::get('/', function () {
    return redirect()->route('pegawai.index');
});

Route::resource('pegawai', KesehatanController::class);
