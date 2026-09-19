<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Listing;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::withCount(['listings' => function ($query) {
            $query->where('status', 'published');
        }])->paginate(12);

        return view('cities.index', ['cities' => $cities]);
    }

    public function show(City $city)
    {
        $listings = Listing::published()
            ->where('city_id', $city->id)
            ->with(['category', 'city', 'user', 'images'])
            ->latest()
            ->paginate(12);

        $categories = Category::whereHas('listings', function ($query) use ($city) {
            $query->where('city_id', $city->id)->where('status', 'published');
        })->get();

        return view('cities.show', [
            'city' => $city,
            'listings' => $listings,
            'categories' => $categories,
        ]);
    }

    public function showWithCategory(City $city, Category $category)
    {
        $listings = Listing::published()
            ->where('city_id', $city->id)
            ->where('category_id', $category->id)
            ->with(['category', 'city', 'user', 'images'])
            ->latest()
            ->paginate(12);

        $relatedCategories = Category::whereHas('listings', function ($query) use ($city) {
            $query->where('city_id', $city->id)->where('status', 'published');
        })->get();

        return view('cities.show-with-category', [
            'city' => $city,
            'category' => $category,
            'listings' => $listings,
            'relatedCategories' => $relatedCategories,
        ]);
    }
}
