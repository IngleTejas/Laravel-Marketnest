<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Listing;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Listing $listing)
    {
        $user = auth()->user();
        $favorite = $user->favorites()->where('listing_id', $listing->id)->first();

        if ($favorite) {
            $favorite->delete();
            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['favorited' => false]);
            }
            return back()->with('success', 'Removed from favorites.');
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'listing_id' => $listing->id,
            ]);
            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['favorited' => true]);
            }
            return back()->with('success', 'Added to favorites.');
        }
    }

    public function index()
    {
        $listings = auth()->user()->favorites()
            ->with('listing.category', 'listing.city', 'listing.images')
            ->latest()
            ->paginate(12);

        return view('favorites', ['listings' => $listings]);
    }
}
