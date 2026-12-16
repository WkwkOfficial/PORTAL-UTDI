<?php

use Illuminate\Support\Facades\Route;

$frontendUrl = fn (): string => rtrim((string) config('app.frontend_url'), '/');

Route::get('/', fn () => redirect()->away($frontendUrl()))->name('home');
Route::get('/login', fn () => redirect()->away($frontendUrl().'/login'))->name('login');
Route::get('/admin/{path?}', function (?string $path = null) use ($frontendUrl) {
    return redirect()->away($frontendUrl().'/admin'.($path ? '/'.$path : ''));
})->where('path', '.*');
