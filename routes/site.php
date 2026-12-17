<?php

use App\Http\Controllers\Site\AppointmentController;
use App\Http\Controllers\Site\ArticleController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\SerialManageController;
use App\Http\Controllers\Site\SerialStatusController;
use App\Http\Controllers\Site\ServiceController;
use Illuminate\Support\Facades\Route;

// Public pages. Registered once per locale by routes/web.php, so every
// name here exists as "en.*" and "bn.*". Use localized_route('…') in views.

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('about', [PageController::class, 'about'])->name('about');
Route::get('services', [ServiceController::class, 'index'])->name('services.index');
Route::get('services/{slug}', [ServiceController::class, 'show'])->name('services.show')->where('slug', '[a-z0-9-]+');
Route::get('chamber', [PageController::class, 'chamber'])->name('chamber');
// The videos page was retired: old links and search results land on the gallery.
Route::get('videos', [PageController::class, 'videos'])->name('videos');
Route::get('reviews', [PageController::class, 'reviews'])->name('reviews');
Route::get('gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('articles/{slug}/preview', [ArticleController::class, 'preview'])->name('articles.preview')->middleware('signed')->where('slug', '[a-z0-9-]+');
Route::get('articles/{slug}', [ArticleController::class, 'show'])->name('articles.show')->where('slug', '[a-z0-9-]+');
Route::get('faq', [PageController::class, 'faq'])->name('faq');
Route::get('appointment', [AppointmentController::class, 'create'])->name('appointment');
Route::post('appointment', [AppointmentController::class, 'store'])->name('appointment.store')->middleware('throttle:appointments');
Route::get('serial-status', [SerialStatusController::class, 'show'])->name('serial-status');
Route::post('serial-status', [SerialStatusController::class, 'lookup'])->name('serial-status.lookup')->middleware('throttle:serial-status');
// Short link in the reminder SMS: see the serial, cancel if the patient cannot come.
Route::get('r/{token}', [SerialManageController::class, 'show'])->name('serial.manage')->where('token', '[a-z0-9]{10}')->middleware('throttle:serial-manage');
Route::post('r/{token}', [SerialManageController::class, 'cancel'])->name('serial.manage.cancel')->where('token', '[a-z0-9]{10}')->middleware('throttle:serial-manage');
