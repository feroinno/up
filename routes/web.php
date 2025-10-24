<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\AccountingController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Items routes
Route::prefix('items')->group(function () {
    Route::get('/authors', [ItemController::class, 'authors'])->name('items.authors');
    Route::get('/books', [ItemController::class, 'books'])->name('items.books');
    Route::get('/publishings', [ItemController::class, 'publishings'])->name('items.publishings');
    Route::get('/types-of-books', [ItemController::class, 'typesOfBooks'])->name('items.types-of-books');
});

// Readers routes
Route::prefix('readers')->group(function () {
    Route::get('/groups', [ReaderController::class, 'groups'])->name('readers.groups');
    Route::get('/readers', [ReaderController::class, 'readers'])->name('readers.readers');
    Route::post('/readers', [ReaderController::class, 'storeReader'])->name('readers.store');
});

// Accounting routes
Route::prefix('accounting')->group(function () {
    Route::get('/issuance', [AccountingController::class, 'issuance'])->name('accounting.issuance');
    Route::get('/return', [AccountingController::class, 'return'])->name('accounting.return');
    Route::post('/issue', [AccountingController::class, 'issueBooks'])->name('accounting.issue');
    Route::post('/return-books', [AccountingController::class, 'returnBooks'])->name('accounting.returnBooks');
});
