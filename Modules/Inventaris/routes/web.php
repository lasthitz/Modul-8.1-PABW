<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventaris\App\Http\Controllers\InventarisController;

Route::middleware(['auth'])->group(function () {
    Route::get('inventaris', [InventarisController::class, 'index'])->name('inventaris.index');
    Route::get('inventaris/create', [InventarisController::class, 'create'])->name('inventaris.create');
    Route::post('inventaris', [InventarisController::class, 'store'])->name('inventaris.store');
    Route::get('inventaris/{id}/edit', [InventarisController::class, 'edit'])->name('inventaris.edit');
    Route::put('inventaris/{id}', [InventarisController::class, 'update'])->name('inventaris.update');
    Route::delete('inventaris/{id}', [InventarisController::class, 'destroy'])->name('inventaris.destroy');
});

