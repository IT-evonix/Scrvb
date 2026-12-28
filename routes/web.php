<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/research', [PageController::class, 'research'])->name('research');
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/collaborations', [PageController::class, 'collaborations'])->name('collaborations');
Route::get('/faculty', [PageController::class, 'faculty'])->name('faculty');
Route::get('/director', [PageController::class, 'director'])->name('director');
Route::get('/deputy-director', [PageController::class, 'deputyDirector'])->name('deputy-director');
Route::get('/news-events', [PageController::class, 'newsEvents'])->name('news-events');
Route::get('/news-events/{slug}', [PageController::class, 'showNewsEvent'])->name('news-events.show');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
Route::post('/contact-us', [PageController::class, 'submitContact'])->name('contact.submit');
