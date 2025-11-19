<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyProfileController;
use App\Models\CompanyProfile;

// Redirect old /home to company profile admin page
Route::get('/home', function () {
    return redirect('/tciprofile');
});

// Dashboard (show company profile data)
Route::get('/tciprofile', function () {
    $companyProfile = CompanyProfile::first();
    return view('tciprofile', compact('companyProfile'));
})->middleware(['auth', 'verified'])->name('tciprofile');

// Profile (Breeze default)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    $companyProfile = CompanyProfile::first();
    return view('dashboard', compact('companyProfile'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/gov-links', function () {
    return view('gov-links');  // matches resources/views/gov-links.blade.php
})->name('gov-links');


// Admin company profile editor
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/company-profile', [CompanyProfileController::class, 'edit'])->name('company-profile.edit');
    Route::put('/admin/company-profile', [CompanyProfileController::class, 'update'])->name('company-profile.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/member', function () {
        return view('member.portal'); // Create this view file
    })->name('member.portal');
});

require __DIR__.'/auth.php';
