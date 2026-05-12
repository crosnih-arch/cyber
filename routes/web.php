<?php

use Illuminate\Support\Facades\Route;
use App\Models\Portfolio;
use App\Http\Controllers\Admin\PortfolioController;

Route::get('/', function () {

    $portfolio = Portfolio::latest()->get();

    return view('welcome', compact('portfolio'));

});

Route::middleware(['auth'])->group(function () {

    Route::resource('/admin/portfolio', PortfolioController::class);

});

require __DIR__.'/auth.php';
