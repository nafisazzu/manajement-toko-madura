<?php

use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Week 12: File Upload & Storage
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/programs');

Route::resource('programs', ProgramController::class);
