<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LlmsTextController;
use App\Http\Controllers\SocialiteController;
use App\Http\Middleware\HandleAiBots;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->middleware(HandleAiBots::class)->name('home');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('blog.show');

Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('case-studies.show');

Route::get('/{file}', LlmsTextController::class)->whereIn('file', ['llms.txt', 'llms-full.txt'])->name('llms');

Route::get('/auth/{provider}/redirect', [SocialiteController::class, 'redirect'])->name('social.redirect');
Route::match(['GET', 'POST'], '/auth/{provider}/callback', [SocialiteController::class, 'callback'])->name('social.callback');
Route::post('/auth/logout', [SocialiteController::class, 'logout'])->name('signee.logout');
