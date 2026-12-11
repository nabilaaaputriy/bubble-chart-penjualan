<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::middleware('site-auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('produk.index');
    });

    Route::resource('produk', ProdukController::class)->except(['show']);
});
