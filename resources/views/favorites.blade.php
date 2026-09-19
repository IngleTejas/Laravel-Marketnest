@extends('layout')

@section('title', 'Favorites - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">My Favorites</h1>

    @if($listings->isEmpty())
        <div class="bg-white rounded-lg p-12 text-center">
            <p class="text-gray-600 mb-4">You haven't added any favorites yet.</p>
            <a href="{{ route('search') }}" class="text-blue-600 font-semibold hover:underline">Start browsing →</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($listings as $favorite)
                <x-listing-card :listing="$favorite->listing" />
            @endforeach
        </div>

        <div class="mt-8">
            {{ $listings->links() }}
        </div>
    @endif
</div>
@endsection
