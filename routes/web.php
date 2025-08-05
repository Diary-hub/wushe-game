<?php

use App\Models\Word;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $wordOfTheDay = Word::where('date', Carbon::today())->first();

    return Inertia::render('Welcome', [
        'solution' => $wordOfTheDay ? $wordOfTheDay->word : null,
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
});

// Leave the other routes for dashboard, etc. as they are
require __DIR__ . '/auth.php';
