<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ContactController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [ContactController::class, 'index'])->name('contacts.index');
Route::get('/contacts/create', [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
Route::get('/contacts/{id}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
Route::put('/contacts/{id}', [ContactController::class, 'update'])->name('contacts.update');
Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');

/* Route::get('/contacts/import', [ContactController::class, 'showImportForm'])->name('contacts.import');
Route::post('/contacts/import', [ContactController::class, 'import'])->name('contacts.import.store');
 */

Route::post('/contacts/import', [ContactController::class, 'import'])->name('contacts.import');

