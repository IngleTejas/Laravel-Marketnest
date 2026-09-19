<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Search and Browse
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Categories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/category/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

// Cities
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/city/{city:slug}', [CityController::class, 'show'])->name('cities.show');

// Listings
Route::get('/listing/{listing:slug}', [ListingController::class, 'show'])->name('listings.show');

// AJAX endpoints for dependent dropdowns
Route::get('/api/states', [SearchController::class, 'getStates'])->name('api.states');
Route::get('/api/cities', [SearchController::class, 'getCities'])->name('api.cities');
Route::get('/api/areas', [SearchController::class, 'getAreas'])->name('api.areas');
Route::get('/api/subcategories', [SearchController::class, 'getSubcategories'])->name('api.subcategories');

// Authentication routes (using Laravel Breeze)
Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        auth()->attempt($request->only('email', 'password'));

        return redirect()->route('dashboard');
    });

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid credentials.');
    });
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', function () {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/my-listings', [DashboardController::class, 'myListings'])->name('my-listings');

    // Listings Management
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::put('/listings/{listing}/mark-as-sold', [ListingController::class, 'markAsSold'])->name('listings.mark-as-sold');

    // Favorites
    Route::post('/favorites/{listing}/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites');
});

// Catch-all route for city and category filtering (must be at the end)
Route::get('/{city:slug}/{category:slug}', [CityController::class, 'showWithCategory'])
    ->withoutScopedBindings()
    ->name('cities.show-with-category');
