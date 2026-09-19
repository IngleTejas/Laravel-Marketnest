<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('listings')->paginate(12);

        return view('categories.index', ['categories' => $categories]);
    }

    public function show(Category $category)
    {
        $query = Listing::published()
            ->where('category_id', $category->id);

        if (request()->filled('subcategory')) {
            $query->where('subcategory_id', request('subcategory'));
        }

        $listings = $query->with(['category', 'city', 'user', 'images'])
            ->latest()
            ->paginate(12)
            ->appends(request()->query());

        $subcategories = $category->subcategories;

        return view('categories.show', [
            'category' => $category,
            'listings' => $listings,
            'subcategories' => $subcategories,
        ]);
    }
}
