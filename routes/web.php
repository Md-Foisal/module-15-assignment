<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

Route::get('/', [PageController::class, 'index']);
Route::get('/projects', [PageController::class, 'projects']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/resume', [PageController::class, 'resume']);

// New routes for form submission
Route::post('/contact', [ContactController::class, 'store'])->name('contact.submit');
Route::get('/confirmation', [ContactController::class, 'showConfirmation'])->name('contact.confirmation');