<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/projects/{index}', [PortfolioController::class, 'project'])->whereNumber('index')->name('project');
Route::get('/lang/{locale}', [PortfolioController::class, 'lang'])->where('locale', 'en|id')->name('lang');
