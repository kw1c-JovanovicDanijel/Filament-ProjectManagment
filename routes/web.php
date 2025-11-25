<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return to_route('filament.admin.auth.login');
});

Route::get('/tinker', function () {
    dd(\App\Models\User::all());
});
