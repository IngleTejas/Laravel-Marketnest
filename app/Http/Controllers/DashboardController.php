<?php

namespace App\Http\Controllers;

use App\Models\Listing;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        $totalListings = $user->listings()->count();
        $publishedListings = $user->listings()->where('status', 'published')->count();
        $soldListings = $user->listings()->where('status', 'sold')->count();
        $inactiveListings = $user->listings()->where('status', 'inactive')->count();

        $recentListings = $user->listings()
            ->with(['category', 'city', 'images'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'totalListings' => $totalListings,
            'publishedListings' => $publishedListings,
            'soldListings' => $soldListings,
            'inactiveListings' => $inactiveListings,
            'recentListings' => $recentListings,
        ]);
    }

    public function myListings()
    {
        $listings = auth()->user()->listings()
            ->with(['category', 'city', 'images'])
            ->latest()
            ->paginate(12);

        return view('my-listings', ['listings' => $listings]);
    }
}
