<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Listing;

class HomeController extends Controller
{
    public function index()
    {
        $popularCategories = Category::withCount('listings')
            ->orderByDesc('listings_count')
            ->take(6)
            ->get();

        $latestListings = Listing::published()
            ->with(['category', 'city', 'images', 'user'])
            ->latest()
            ->take(12)
            ->get();

        $popularCities = City::withCount(['listings' => function ($query) {
            $query->where('status', 'published');
        }])
            ->orderByDesc('listings_count')
            ->take(6)
            ->get();

        return view('home', [
            'popularCategories' => $popularCategories,
            'latestListings' => $latestListings,
            'popularCities' => $popularCities,
        ]);
    }
}
