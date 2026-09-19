@extends('layout')

@section('title', 'Categories - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-8">Browse Categories</h1>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category) }}" class="bg-white rounded-lg p-6 hover:shadow-md transition text-center border border-gray-200">
                <div class="text-3xl mb-2">{{ $category->icon ?? '📦' }}</div>
                <h3 class="font-semibold text-gray-900 mb-1">{{ $category->name }}</h3>
                <p class="text-xs text-gray-600">{{ $category->listings_count }} listings</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $categories->links() }}
    </div>
</div>
@endsection
