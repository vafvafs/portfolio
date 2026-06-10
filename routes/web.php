<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])->name('projects.show');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::post('/chat', [ChatController::class, 'store'])->middleware('throttle:20,1')->name('chat.store');
Route::post('/chat/clear', [ChatController::class, 'destroy'])->middleware('throttle:10,1')->name('chat.clear');
