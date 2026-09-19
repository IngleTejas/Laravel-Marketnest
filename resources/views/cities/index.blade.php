@extends('layout')

@section('title', 'Cities - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-8">Browse Cities</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($cities as $city)
            <a href="{{ route('cities.show', $city) }}" class="bg-white rounded-lg p-6 hover:shadow-md transition border border-gray-200">
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $city->name }}</h3>
                <p class="text-sm text-gray-600">{{ $city->listings_count }} active listings</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $cities->links() }}
    </div>
</div>
@endsection
