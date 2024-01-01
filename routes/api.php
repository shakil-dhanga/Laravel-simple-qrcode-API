<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\QrController;

Route::post('/qr', [QrController::class, 'generate']);
