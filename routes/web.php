<?php

use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/sales/{sale}/print', function (Sale $sale) {
    return view('filament.print.receipt', ['sale' => $sale]);
})->name('sales.print');

Route::get('/admin/purchases/{purchase}/print', function (Purchase $purchase) {
    return view('filament.print.invoice', ['purchase' => $purchase]);
})->name('purchases.print');
