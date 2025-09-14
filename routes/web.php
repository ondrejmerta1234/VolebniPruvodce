<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\FormController;

Route::get('/', function () { // Welcome page
    return Inertia::render('Welcome', );
});

Route::get('/form', function () { // Display the form
    return Inertia::render('FormPage');
});

Route::post('/form', [FormController::class, 'submit']); // Handle form submission

Route::get('/result', function () { // Display results
    $array = session('results',[]); //results are stored in FLASH session by FormController
    return Inertia::render('Result', ['results' => $array]);
});


//require __DIR__.'/auth.php';
