<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ManagerMovieController;
use App\Http\Controllers\ManagerShowController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserMovieController;
use App\Models\Movie;
use App\Models\Role;
use App\Models\Show;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    $movies = Movie::all();
    return view('home.home', [
        'top4movies'    => $movies->sortByDesc('rating')->take(4),
        'newest_movies' => $movies->sortByDesc('release_date')->take(6),
    ]);
})->name('home');

Route::get('/contact', function () {
    return view('pages.contact-us');
})->name('contact-us');

// ===== Auth Routes (Guest only) =====
Route::middleware('guest')->group(function () {

    Route::get('login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('login', [SessionController::class, 'store']);

    Route::get('register', function () {
        $roles = Role::whereNotIn('code', [Role::ADMIN_CODE])->get();
        return view('auth.register', compact('roles'));
    })->name('register');

    Route::post('register', [UserController::class, 'store']);
});

Route::post('logout', [SessionController::class, 'destroy'])
    ->name('logout')
    ->middleware('auth');

// Leads
Route::post('leads', [LeadController::class, 'store'])
    ->middleware('guest')
    ->name('leads');

// Movies (public)
Route::resource('movies', UserMovieController::class, ['only' => ['index', 'show']]);

// Shows JSON (public)
Route::get('json/shows/{show}', function (Show $show) {
    $data = $show->load('room')->toArray();
    $data['reservations'] = $show->reservationsSeats()->map(fn($i) => (int) $i);
    return response()->json($data);
});

// Reservations (auth)
Route::resource('reservations', ReservationController::class)->middleware('auth');

// User Dashboard
Route::get('/dashboard', [UserController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');
    // ✅ បន្ថែមនេះ
Route::put('/profile', [UserController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');

// ===== Admin Panel =====
Route::prefix('admin')->middleware(['auth', 'can:admin'])->group(function () {
    Route::get('dashboard', [AdminUserController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('manager-requests', [AdminUserController::class, 'managerRequests'])->name('users.manager-requests');
    Route::resource('users', AdminUserController::class);
});

// ===== Manager Panel =====
Route::prefix('manager')->middleware(['auth', 'can:manager'])->name('manager.')->group(function () {
    Route::get('dashboard', [ManagerMovieController::class, 'dashboard'])->name('dashboard');
    Route::resource('movies', ManagerMovieController::class);
    Route::resource('shows', ManagerShowController::class);
});