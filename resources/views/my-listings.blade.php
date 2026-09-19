@extends('layout')

@section('title', 'My Listings - MarketNest')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">My Listings</h1>
        <a href="{{ route('listings.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700">New Listing</a>
    </div>

    @if($listings->isEmpty())
        <div class="bg-white rounded-lg p-12 text-center">
            <p class="text-gray-600 mb-4">You haven't created any listings yet.</p>
            <a href="{{ route('listings.create') }}" class="text-blue-600 font-semibold hover:underline">Create your first listing →</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($listings as $listing)
                <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden">
                    <div class="relative overflow-hidden bg-gray-200 h-40">
                        @if($listing->primary_image)
                            <img src="{{ asset('storage/' . $listing->primary_image->image_path) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="flex items-center justify-center text-gray-400 h-full">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        <span class="absolute top-2 right-2 bg-{{ $listing->status === 'published' ? 'green' : ($listing->status === 'sold' ? 'red' : 'orange') }}-500 text-white px-2 py-1 text-xs rounded">{{ ucfirst($listing->status) }}</span>
                    </div>

                    <div class="p-4">
                        <a href="{{ route('listings.show', $listing) }}" class="font-semibold text-gray-900 hover:text-blue-600 line-clamp-2">{{ $listing->title }}</a>
                        <p class="text-sm text-gray-600 mt-1">{{ $listing->category->name }}</p>
                        <p class="text-lg font-bold text-blue-600 mt-2">₹{{ $listing->price ? number_format($listing->price) : 'N/A' }}</p>

                        <div class="mt-4 space-y-2">
                            <a href="{{ route('listings.show', $listing) }}" class="block text-center bg-blue-50 text-blue-600 py-2 rounded text-sm font-semibold hover:bg-blue-100">View</a>
                            <a href="{{ route('listings.edit', $listing) }}" class="block text-center bg-gray-50 text-gray-600 py-2 rounded text-sm font-semibold hover:bg-gray-100">Edit</a>
                            <form action="{{ route('listings.destroy', $listing) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-center bg-red-50 text-red-600 py-2 rounded text-sm font-semibold hover:bg-red-100">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $listings->links() }}
        </div>
    @endif
</div>
@endsection
