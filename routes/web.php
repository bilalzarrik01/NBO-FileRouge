<?php

use App\Http\Controllers\TicketOrderController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/services', 'portal.services', ['portal' => config('vectalia')])->name('services');
Route::controller(TicketOrderController::class)->group(function () {
    Route::get('/subscriptions', 'create')->name('subscriptions');
    Route::post('/subscriptions', 'store')->name('subscriptions.store');
    Route::get('/subscriptions/{reference}', 'show')->name('subscriptions.show');
    Route::post('/subscriptions/{reference}/confirm', 'confirm')->name('subscriptions.confirm');
});
Route::view('/appointments', 'portal.appointments', ['portal' => config('vectalia')])->name('appointments');
Route::view('/about', 'portal.about', ['portal' => config('vectalia')])->name('about');
Route::view('/contact', 'portal.contact', ['portal' => config('vectalia')])->name('contact');
Route::view('/faq', 'portal.faq', ['portal' => config('vectalia')])->name('faq');
