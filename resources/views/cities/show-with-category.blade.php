@extends('layout')

@section('title', $category->name . ' in ' . $city->name . ' - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <nav class="mb-8 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a> /
        <a href="{{ route('cities.show', $city) }}" class="hover:text-blue-600">{{ $city->name }}</a> /
        <span class="text-gray-900">{{ $category->name }}</span>
    </nav>

    <h1 class="text-4xl font-bold mb-2">{{ $category->name }} in {{ $city->name }}</h1>
    <p class="text-gray-600 mb-8">{{ $listings->total() }} listings available</p>

    <div class="mb-8">
        <h2 class="text-lg font-semibold mb-4">Other Categories</h2>
        <div class="flex flex-wrap gap-2">
            @foreach($relatedCategories as $cat)
                <a href="{{ route('cities.show-with-category', [$city, $cat]) }}" class="bg-white rounded px-4 py-2 border border-gray-200 text-sm font-medium hover:bg-blue-50 {{ $cat->id === $category->id ? 'bg-blue-600 text-white border-blue-600' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($listings as $listing)
            <x-listing-card :listing="$listing" />
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-600">No {{ $category->name }} listings found in {{ $city->name }}.</p>
                <a href="{{ route('listings.create') }}" class="text-blue-600 font-semibold hover:underline">Post one →</a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $listings->links() }}
    </div>
</div>
@endsection
