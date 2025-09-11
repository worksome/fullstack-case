<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrustedContactsController;

Route::get('/', [TrustedContactsController::class, 'index'])->name('trusted-contacts');
