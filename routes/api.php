<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BrazilController;

Route::get('/brasil', [BrazilController::class, 'brazil']);
