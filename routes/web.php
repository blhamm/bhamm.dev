<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SocialiteController;
use App\Http\Middleware\HandleAiBots;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->middleware(HandleAiBots::class)->name('home');

Route::get('/llms.txt', function () {
    $path = public_path('llms.txt');

    if (! file_exists($path)) {
        abort(404);
    }

    $content = file_get_contents($path);
    $content ?: throw new Exception('Could not load llms.txt content');

    return response($content, 200, [
        'Content-Type' => 'text/markdown; charset=UTF-8',
    ]);
});

Route::get('/llms-full.txt', function () {
    $path = public_path('llms-full.txt');

    if (! file_exists($path)) {
        abort(404);
    }

    $content = file_get_contents($path);
    $content ?: throw new Exception('Could not load llms-full.txt content');

    return response($content, 200, [
        'Content-Type' => 'text/markdown; charset=UTF-8',
    ]);
});

Route::get('/auth/{provider}/redirect', [SocialiteController::class, 'redirect'])->name('social.redirect');
Route::match(['GET', 'POST'], '/auth/{provider}/callback', [SocialiteController::class, 'callback'])->name('social.callback');
Route::post('/auth/logout', [SocialiteController::class, 'logout'])->name('signee.logout');

// require __DIR__.'/auth.php';
