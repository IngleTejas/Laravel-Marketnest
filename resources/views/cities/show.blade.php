@extends('layout')

@section('title', $city->name . ' - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-8">Buy & Sell in {{ $city->name }}</h1>

    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4">Popular Categories</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('cities.show-with-category', [$city, $category]) }}" class="bg-white rounded-lg p-4 hover:shadow-md transition text-center border border-gray-200">
                    <h3 class="font-semibold text-gray-900 text-sm">{{ $category->name }}</h3>
                </a>
            @endforeach
        </div>
    </div>

    <h2 class="text-2xl font-semibold mb-4">All Listings</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($listings as $listing)
            <x-listing-card :listing="$listing" />
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-600">No listings found in {{ $city->name }}.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $listings->links() }}
    </div>
</div>
@endsection
