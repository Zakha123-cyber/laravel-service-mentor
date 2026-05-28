<?php

use App\Http\Controllers\MentorController;
use Illuminate\Support\Facades\Route;

Route::apiResource('mentors', MentorController::class);
