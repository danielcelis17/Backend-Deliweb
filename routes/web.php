<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, ['index']]->name('welcome.index'));

Route::get('families/{family}', [FamilyController::class, 'show'])

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});