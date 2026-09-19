<div class="card group h-full flex flex-col overflow-hidden">
    <!-- Image Container -->
    <div class="relative overflow-hidden bg-gradient-to-br from-secondary-100 to-secondary-200 h-56">
        <a href="{{ route('listings.show', $listing) }}" class="block w-full h-full">
            @if($listing->primary_image)
                <img src="{{ asset('storage/' . $listing->primary_image->image_path) }}" alt="{{ $listing->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            @else
                <div class="w-full h-full flex items-center justify-center text-secondary-400">
                    <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            @endif
        </a>

        <!-- Status Badge -->
        @if($listing->status === 'sold')
            <div class="absolute top-3 right-3 animate-slide-down">
                <span class="badge badge-danger">SOLD</span>
            </div>
        @else
            <div class="absolute top-3 left-3 animate-slide-down">
                <span class="badge badge-primary">{{ ucfirst($listing->listing_type) }}</span>
            </div>
        @endif

        <!-- Overlay gradient on hover -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
    </div>

    <!-- Content -->
    <div class="p-5 flex-1 flex flex-col">
        <!-- Category -->
        <div class="mb-3">
            <span class="badge badge-primary text-xs">{{ $listing->category->name }}</span>
        </div>

        <!-- Title -->
        <a href="{{ route('listings.show', $listing) }}" class="block font-bold text-secondary-900 hover:text-primary-600 line-clamp-2 mb-3 text-base transition-colors duration-250">
            {{ $listing->title }}
        </a>

        <!-- Price -->
        @if($listing->price)
            <div class="mb-3">
                <p class="price-highlight">₹{{ number_format($listing->price) }}</p>
            </div>
        @else
            <div class="mb-3">
                <p class="text-sm font-semibold text-secondary-500">Contact for price</p>
            </div>
        @endif

        <!-- Location -->
        <div class="mb-4 flex items-center text-sm text-secondary-600 space-x-1">
            <svg class="w-4 h-4 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
            </svg>
            <span class="font-medium">{{ $listing->city->name }}</span>
            @if($listing->area)
                <span class="text-secondary-400">·</span>
                <span>{{ $listing->area->name }}</span>
            @endif
        </div>

        <!-- Footer -->
        <div class="mt-auto pt-4 border-t border-secondary-100 flex justify-between items-center text-xs text-secondary-500">
            <div class="flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ $listing->created_at->diffForHumans() }}</span>
            </div>
            <div class="flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <span>{{ $listing->views_count }}</span>
            </div>
        </div>
    </div>
</div>
