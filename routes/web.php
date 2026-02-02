<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;

use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::middleware(['auth'])->group(function () {

    Route::get('/notes', [NoteController::class, 'index'])->name('notes');

    Route::get('/emploi-du-temps', [EmploiDuTempsController::class, 'index'])
        ->name('emploi');

    Route::post('/inscription', [StudentController::class, 'store'])
        ->name('inscription');
});

Route::middleware('auth')->group(function () {
    Route::get('/student/create', [StudentController::class, 'create'])->name('student.create');
    Route::post('/student', [StudentController::class, 'store'])->name('student.store');
});

Route::get('/dashboard', function () {
    if (!auth()->user()->student) {
        return redirect()->route('student.create');
    }
    return inertia('Dashboard');
})->middleware('auth')->name('dashboard');





Route::get('/', [HomeController::class, 'index'])->name('home');

