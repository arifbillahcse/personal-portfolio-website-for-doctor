<?php

use App\Http\Controllers\Site\HomeController;
use Illuminate\Support\Facades\Route;

// Public pages. Registered once per locale by routes/web.php.
// Phase 3 adds: about, services, services/{service}, chamber, videos,
// reviews, articles, articles/{article}, faq, contact, appointment.

Route::get('/', HomeController::class)->name('home');
