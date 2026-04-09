<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/services', 'portal.services', ['portal' => config('vectalia')])->name('services');
Route::view('/subscriptions', 'portal.subscriptions', ['portal' => config('vectalia')])->name('subscriptions');
Route::view('/appointments', 'portal.appointments', ['portal' => config('vectalia')])->name('appointments');
Route::view('/about', 'portal.about', ['portal' => config('vectalia')])->name('about');
Route::view('/contact', 'portal.contact', ['portal' => config('vectalia')])->name('contact');
Route::view('/faq', 'portal.faq', ['portal' => config('vectalia')])->name('faq');
