@extends('layout')

@section('title', 'Search - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Search Results</h1>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Filters -->
        <div class="bg-white rounded-lg p-4 h-fit">
            <h3 class="font-bold mb-4">Filters</h3>

            <form action="{{ route('search') }}" method="GET" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-2">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="w-full px-3 py-2 border rounded text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Category</label>
                    <select name="category_id" class="w-full px-3 py-2 border rounded text-sm">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">City</label>
                    <select name="city_id" class="w-full px-3 py-2 border rounded text-sm">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ request('city_id') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Type</label>
                    <select name="listing_type" class="w-full px-3 py-2 border rounded text-sm">
                        <option value="">All Types</option>
                        <option value="product" {{ request('listing_type') == 'product' ? 'selected' : '' }}>Product</option>
                        <option value="service" {{ request('listing_type') == 'service' ? 'selected' : '' }}>Service</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Min Price</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" class="w-full px-3 py-2 border rounded text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Max Price</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="999999" class="w-full px-3 py-2 border rounded text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2 border rounded text-sm">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price Low to High</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price High to Low</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-semibold hover:bg-blue-700">Apply Filters</button>
            </form>
        </div>

        <!-- Results -->
        <div class="lg:col-span-3">
            <p class="text-gray-600 mb-6">{{ $listings->total() }} listings found</p>

            @if($listings->isEmpty())
                <div class="text-center py-12 bg-white rounded-lg">
                    <p class="text-gray-600">No listings match your criteria.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($listings as $listing)
                        <x-listing-card :listing="$listing" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $listings->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
