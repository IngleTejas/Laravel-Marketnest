@extends('layout')

@section('title', $listing->title . ' - MarketNest')
@section('meta_description', substr($listing->description, 0, 160))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <nav class="mb-8 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a> /
        <a href="{{ route('categories.show', $listing->category) }}" class="hover:text-blue-600">{{ $listing->category->name }}</a> /
        <span class="text-gray-900">{{ $listing->title }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Left: Images -->
        <div class="md:col-span-2">
            @if($listing->images->isNotEmpty())
                <div class="mb-4">
                    <img id="mainImage" src="{{ asset('storage/' . $listing->primary_image->image_path) }}" alt="{{ $listing->title }}" class="w-full h-96 object-cover rounded-lg">
                </div>
                @if($listing->images->count() > 1)
                    <div class="flex gap-2 overflow-x-auto">
                        @foreach($listing->images as $image)
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="" class="w-20 h-20 object-cover rounded cursor-pointer hover:opacity-75" onclick="document.getElementById('mainImage').src='{{ asset('storage/' . $image->image_path) }}'">
                        @endforeach
                    </div>
                @endif
            @else
                <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            @endif

            <!-- Description -->
            <div class="bg-white rounded-lg p-6 mt-8">
                <h2 class="text-2xl font-bold mb-4">Details</h2>
                <div class="prose prose-sm max-w-none">{{ nl2br(e($listing->description)) }}</div>
            </div>

            <!-- Related Listings -->
            @if($relatedListings->isNotEmpty())
                <div class="mt-12">
                    <h2 class="text-2xl font-bold mb-6">Similar Listings</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedListings as $related)
                            <x-listing-card :listing="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right: Details -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                @if($listing->status === 'sold')
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 font-semibold">
                        SOLD
                    </div>
                @endif

                <h1 class="text-3xl font-bold mb-2">{{ $listing->title }}</h1>

                @if($listing->price)
                    <p class="text-4xl font-bold text-blue-600 mb-4">₹{{ number_format($listing->price) }}</p>
                @endif

                <div class="mb-6 pb-6 border-b border-gray-200">
                    <p class="text-gray-600 mb-2">
                        <strong>📍 Location:</strong> {{ $listing->city->name }}
                        @if($listing->area)
                            - {{ $listing->area->name }}
                        @endif
                    </p>
                    <p class="text-gray-600 mb-2"><strong>🏷️ Category:</strong> {{ $listing->category->name }}</p>
                    <p class="text-gray-600 mb-2"><strong>📅 Posted:</strong> {{ $listing->created_at->format('M d, Y') }}</p>
                    <p class="text-gray-600"><strong>👁️ Views:</strong> {{ $listing->views_count }}</p>
                </div>

                <!-- Seller Info -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h3 class="font-bold mb-3">Seller Information</h3>
                    <p class="text-gray-700">{{ $listing->user->name }}</p>
                    <p class="text-gray-600 text-sm">Member since {{ $listing->user->created_at->format('M Y') }}</p>
                    <p class="text-gray-600 text-sm">{{ $listing->user->listings->count() }} total listings</p>
                </div>

                <!-- Actions -->
                <div class="space-y-3">
                    <button class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700">
                        Contact Seller
                    </button>

                    @auth
                        <form action="{{ route('favorites.toggle', $listing) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full border-2 border-red-200 text-red-600 py-3 rounded-lg font-semibold hover:bg-red-50">
                                @if($isFavorited)
                                    ❤️ Remove from Favorites
                                @else
                                    🤍 Add to Favorites
                                @endif
                            </button>
                        </form>

                        @if(auth()->user()->id === $listing->user_id)
                            <a href="{{ route('listings.edit', $listing) }}" class="block text-center border-2 border-blue-200 text-blue-600 py-3 rounded-lg font-semibold hover:bg-blue-50">
                                Edit Listing
                            </a>

                            <form action="{{ route('listings.mark-as-sold', $listing) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="w-full border-2 border-orange-200 text-orange-600 py-3 rounded-lg font-semibold hover:bg-orange-50">
                                    Mark as Sold
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block text-center border-2 border-blue-200 text-blue-600 py-3 rounded-lg font-semibold hover:bg-blue-50">
                            Login to Add to Favorites
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
