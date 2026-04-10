<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\TicketController;

Route::get('/', [HomeController::class, 'index'])->name('login');
Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');


Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');
Route::get('/projets/create', [ProjetController::class, 'create'])->name('projets.create');
Route::post('/projets', [ProjetController::class, 'store'])->name('projets.store');
Route::delete('/projets/{id}', [ProjetController::class, 'destroy'])->name('projets.destroy');
Route::resource('tickets', TicketController::class)->except(['show']);
Route::get('/tickets/{id}/details', [TicketController::class, 'details'])->name('tickets.details');


