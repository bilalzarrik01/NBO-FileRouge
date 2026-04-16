<?php

use App\Http\Controllers\CardRechargeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketOrderController;
use App\Http\Controllers\SupportRequestController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('auth')->group(function () {
    Route::view('/services', 'portal.services', ['portal' => config('vectalia')])->name('services');
    Route::view('/appointments', 'portal.appointments', ['portal' => config('vectalia')])->name('appointments');
    Route::post('/appointments', [CardRechargeController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{reference}', [CardRechargeController::class, 'show'])->name('appointments.show');
    Route::view('/about', 'portal.about', ['portal' => config('vectalia')])->name('about');
    Route::view('/contact', 'portal.contact', ['portal' => config('vectalia')])->name('contact');
    Route::post('/contact', [SupportRequestController::class, 'store'])->name('contact.store');
    Route::view('/faq', 'portal.faq', ['portal' => config('vectalia')])->name('faq');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::controller(TicketOrderController::class)->group(function () {
        Route::get('/subscriptions', 'create')->name('subscriptions');
        Route::post('/subscriptions', 'store')->name('subscriptions.store');
        Route::get('/subscriptions/{reference}', 'show')->name('subscriptions.show');
        Route::post('/subscriptions/{reference}/confirm', 'confirm')->name('subscriptions.confirm');
    });
});

require __DIR__.'/auth.php';
