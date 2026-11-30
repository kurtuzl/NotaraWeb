<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

// Notes Dashboard (Read + search / filter)
Route::get('/', [NoteController::class, 'index'])->name('notes.index');

// Notes CRUD
Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
Route::put('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
Route::patch('/notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
Route::patch('/notes/{note}/archive', [NoteController::class, 'toggleArchive'])->name('notes.archive');

// Categories CRUD
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
