<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\State;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function create()
    {
        $countries = Country::with('states')->get();
        $categories = Category::with('subcategories')->get();

        return view('listings.create', [
            'countries' => $countries,
            'categories' => $categories,
        ]);
    }

    public function store(StoreListingRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($data['title']) . '-' . uniqid();
        $data['status'] = 'published';

        $listing = Listing::create($data);

        if ($request->hasFile('images')) {
            $isPrimary = true;
            foreach ($request->file('images') as $image) {
                $path = $image->store('listings', 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                ]);
                $isPrimary = false;
            }
        }

        return redirect()->route('listings.show', $listing)->with('success', 'Listing published successfully!');
    }

    public function show(Listing $listing)
    {
        $listing->increment('views_count');
        $listing->load(['user', 'category', 'subcategory', 'city', 'state', 'area', 'images']);

        $relatedListings = Listing::published()
            ->where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->where('city_id', $listing->city_id)
            ->with(['category', 'city', 'images'])
            ->limit(6)
            ->get();

        $isFavorited = $listing->isFavoritedBy(auth()->user());

        return view('listings.show', [
            'listing' => $listing,
            'relatedListings' => $relatedListings,
            'isFavorited' => $isFavorited,
        ]);
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);

        $countries = Country::with('states')->get();
        $categories = Category::with('subcategories')->get();
        $states = $listing->country ? $listing->country->states : collect();
        $cities = $listing->state ? $listing->state->cities : collect();
        $areas = $listing->city ? $listing->city->areas : collect();

        return view('listings.edit', [
            'listing' => $listing,
            'countries' => $countries,
            'categories' => $categories,
            'states' => $states,
            'cities' => $cities,
            'areas' => $areas,
        ]);
    }

    public function update(UpdateListingRequest $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        $data = $request->validated();
        $listing->update($data);

        if ($request->hasFile('images')) {
            $isPrimary = true;
            foreach ($request->file('images') as $image) {
                $path = $image->store('listings', 'public');
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                ]);
                $isPrimary = false;
            }
        }

        return redirect()->route('listings.show', $listing)->with('success', 'Listing updated successfully!');
    }

    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);

        $listing->delete();

        return redirect()->route('my-listings')->with('success', 'Listing deleted successfully!');
    }

    public function markAsSold(Listing $listing)
    {
        $this->authorize('update', $listing);

        $listing->update(['status' => 'sold']);

        return back()->with('success', 'Listing marked as sold!');
    }
}
