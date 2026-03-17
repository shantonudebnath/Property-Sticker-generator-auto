<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StickerController;

Route::get('/', function () {
    return redirect('/sticker');
});

Route::get('/sticker', [StickerController::class, 'index'])
    ->name('sticker.form');

Route::post('/sticker/preview', [StickerController::class, 'preview'])
    ->name('sticker.preview');
