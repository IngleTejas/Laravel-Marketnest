<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::published()->with(['category', 'city', 'user', 'images']);

        if ($request->filled('q')) {
            $query->search($request->q);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->filled('listing_type')) {
            $query->where('listing_type', $request->listing_type);
        }

        if ($request->filled('min_price') || $request->filled('max_price')) {
            $query->priceRange($request->min_price, $request->max_price);
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'oldest':
                    $query->oldest();
                    break;
                case 'newest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $listings = $query->paginate(12)->appends($request->query());

        $categories = Category::all();
        $cities = City::all();

        return view('search', [
            'listings' => $listings,
            'categories' => $categories,
            'cities' => $cities,
        ]);
    }

    public function getStates(Request $request)
    {
        $country = $request->country_id;
        $states = \App\Models\State::where('country_id', $country)->get();
        return response()->json($states);
    }

    public function getCities(Request $request)
    {
        $state = $request->state_id;
        $cities = City::where('state_id', $state)->get();
        return response()->json($cities);
    }

    public function getAreas(Request $request)
    {
        $city = $request->city_id;
        $areas = \App\Models\Area::where('city_id', $city)->get();
        return response()->json($areas);
    }

    public function getSubcategories(Request $request)
    {
        $category = $request->category_id;
        $subcategories = \App\Models\Subcategory::where('category_id', $category)->get();
        return response()->json($subcategories);
    }
}
