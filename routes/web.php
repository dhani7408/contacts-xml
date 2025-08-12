<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ContactController;

Route::get('/', fn() => redirect()->route('contacts.index'));

Route::resource('contacts', ContactController::class);

Route::get('import-data', [ContactController::class, 'importForm'])->name('contacts.import.form');
Route::post('contacts/import', [ContactController::class, 'import'])->name('contacts.import');

