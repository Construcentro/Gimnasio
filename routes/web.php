<?php

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Users\Create as UsersCreate;
use App\Livewire\Payments\Create as PaymentsCreate;
use App\Livewire\Payments\Index as PaymentsIndex;
use App\Livewire\Users\Edit as UsersEdit;
use App\Livewire\Users\Index as UsersIndex;
use App\Livewire\Users\Show as UsersShow;
use App\Livewire\Routines\Create as RoutinesCreate;
use App\Livewire\Routines\Edit as RoutinesEdit;
use App\Livewire\Routines\Index as RoutinesIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featuredRoutines = \App\Models\Routine::where('is_featured', true)->take(3)->get();
    if ($featuredRoutines->isEmpty()) {
        $featuredRoutines = \App\Models\Routine::latest()->take(3)->get();
    }
    return view('welcome', compact('featuredRoutines'));
})->name('home');

Route::get('/routines', function () {
    $routines = \App\Models\Routine::all();
    return view('routines.public', compact('routines'));
})->name('routines.public');

Route::get('/routines/{routine:slug}', \App\Livewire\Routines\Show::class)->name('routines.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/users/create', UsersCreate::class)->name('users.create');
        Route::get('/users/{user:slug}/edit', UsersEdit::class)->name('users.edit');
        Route::get('/users/{user:slug}', UsersShow::class)->name('users.show');
        Route::get('/users', UsersIndex::class)->name('users.index');

        Route::get('/payments/create', PaymentsCreate::class)->name('payments.create');
        Route::get('/payments', PaymentsIndex::class)->name('payments.index');

        Route::get('/routines/create', RoutinesCreate::class)->name('routines.create');
        Route::get('/routines/{routine:slug}/edit', RoutinesEdit::class)->name('routines.edit');
        Route::get('/routines', RoutinesIndex::class)->name('routines.index');
        Route::get('/reports/pdf', [ReportController::class, 'exportPDF'])->name('reports.pdf');

        Route::get('/reports', function () {
            return view('admin.reports');
        })->name('reports');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
