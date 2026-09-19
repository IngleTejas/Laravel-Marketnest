@extends('layout')

@section('title', 'Dashboard - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg p-6 shadow">
            <p class="text-gray-600 text-sm">Total Listings</p>
            <p class="text-3xl font-bold">{{ $totalListings }}</p>
        </div>
        <div class="bg-white rounded-lg p-6 shadow">
            <p class="text-gray-600 text-sm">Published</p>
            <p class="text-3xl font-bold text-green-600">{{ $publishedListings }}</p>
        </div>
        <div class="bg-white rounded-lg p-6 shadow">
            <p class="text-gray-600 text-sm">Sold</p>
            <p class="text-3xl font-bold text-orange-600">{{ $soldListings }}</p>
        </div>
        <div class="bg-white rounded-lg p-6 shadow">
            <p class="text-gray-600 text-sm">Inactive</p>
            <p class="text-3xl font-bold text-red-600">{{ $inactiveListings }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Recent Listings</h2>
            <a href="{{ route('listings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">New Listing</a>
        </div>

        @if($recentListings->isEmpty())
            <p class="text-gray-600 text-center py-8">No listings yet. <a href="{{ route('listings.create') }}" class="text-blue-600 font-semibold">Create your first listing</a></p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach($recentListings as $listing)
                    <x-listing-card :listing="$listing" />
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
