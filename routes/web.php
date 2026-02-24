<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/libri', [BookController::class, 'index'])
    ->name('books.index');
Route::get('/libri/create', [BookController::class, 'create'])
    ->name('books.create')
    ->middleware('auth');
Route::post('/libri/store', [BookController::class, 'store'])
    ->name('books.store');
Route::get('/libri/{book}', [BookController::class, 'show'])
    ->name('books.show')
    ->middleware('auth');

Route::get('/libri/modifica/{book}', [BookController::class, 'edit'])
    ->name('books.edit')
    ->middleware('auth');
Route::put('/libri/update/{book}', [BookController::class, 'update'])
    ->name('books.update');

Route::resource('/author', AuthorController::class);
