@extends('layout')

@section('title', $category->name . ' - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-2">{{ $category->name }}</h1>
    <p class="text-gray-600 mb-8">{{ $listings->total() }} listings available</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        @foreach($subcategories as $sub)
            <a href="{{ route('categories.show', $sub->category) }}?subcategory={{ $sub->id }}" class="bg-white rounded-lg p-4 hover:shadow-md transition border border-gray-200">
                <h3 class="font-semibold text-gray-900">{{ $sub->name }}</h3>
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($listings as $listing)
            <x-listing-card :listing="$listing" />
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-600">No listings found in this category.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $listings->links() }}
    </div>
</div>
@endsection
