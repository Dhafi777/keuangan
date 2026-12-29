<?php

use App\Http\Controllers\GeneralLedgerController;
use App\Http\Controllers\JournalEntryController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/jurnal-umum');

Route::post('jurnal-umum/{journalEntry}/restore', [JournalEntryController::class, 'restore'])
    ->withTrashed()
    ->name('jurnal-umum.restore');

Route::delete('jurnal-umum/{journalEntry}/force-delete', [JournalEntryController::class, 'forceDelete'])
    ->withTrashed()
    ->name('jurnal-umum.force-delete');

Route::resource('jurnal-umum', JournalEntryController::class)
    ->parameters(['jurnal-umum' => 'journalEntry']);

Route::get('buku-besar', [GeneralLedgerController::class, 'index'])
    ->name('buku-besar.index');

Route::get('buku-besar', [GeneralLedgerController::class, 'index'])
    ->name('buku-besar.index');

Route::post('buku-besar/saldo-awal', [GeneralLedgerController::class, 'storeOpeningBalance'])
    ->name('buku-besar.opening-balance.store');