@extends('layout')

@section('title', 'Create New Listing - MarketNest')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Create a New Listing</h1>

    <form action="{{ route('listings.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-8">
        @csrf

        <!-- Listing Type -->
        <div class="mb-8 pb-8 border-b">
            <h2 class="text-xl font-semibold mb-4">Listing Type</h2>
            <div class="space-y-3">
                <label class="flex items-center">
                    <input type="radio" name="listing_type" value="product" class="form-radio" required>
                    <span class="ml-3">Product</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="listing_type" value="service" class="form-radio" required>
                    <span class="ml-3">Service</span>
                </label>
            </div>
            @error('listing_type')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Basic Information -->
        <div class="mb-8 pb-8 border-b">
            <h2 class="text-xl font-semibold mb-4">Basic Information</h2>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g., iPhone 15 128GB" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                @error('title')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Description *</label>
                <textarea name="description" placeholder="Describe your listing in detail..." class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" rows="6" required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Category *</label>
                    <select name="category_id" id="category" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Subcategory *</label>
                    <select name="subcategory_id" id="subcategory" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                        <option value="">Select Subcategory</option>
                    </select>
                    @error('subcategory_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Location -->
        <div class="mb-8 pb-8 border-b">
            <h2 class="text-xl font-semibold mb-4">Location</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Country *</label>
                    <select name="country_id" id="country" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                        <option value="">Select Country</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                    @error('country_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">State *</label>
                    <select name="state_id" id="state" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                        <option value="">Select State</option>
                    </select>
                    @error('state_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">City *</label>
                    <select name="city_id" id="city" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                        <option value="">Select City</option>
                    </select>
                    @error('city_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Area</label>
                    <select name="area_id" id="area" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600">
                        <option value="">Select Area</option>
                    </select>
                    @error('area_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Pricing -->
        <div class="mb-8 pb-8 border-b">
            <h2 class="text-xl font-semibold mb-4">Pricing</h2>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Price</label>
                <input type="number" name="price" value="{{ old('price') }}" placeholder="0" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" step="0.01">
                @error('price')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Images -->
        <div class="mb-8 pb-8 border-b">
            <h2 class="text-xl font-semibold mb-4">Images</h2>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Upload Images</label>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full">
                <p class="text-sm text-gray-600 mt-2">Accepted formats: jpg, jpeg, png, webp (Max 5MB each)</p>
                @error('images.*')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Submit -->
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700">Publish Listing</button>
            <a href="{{ route('dashboard') }}" class="bg-gray-300 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-400">Cancel</a>
        </div>
    </form>
</div>

<script>
const categorySelect = document.getElementById('category');
const subcategorySelect = document.getElementById('subcategory');
const countrySelect = document.getElementById('country');
const stateSelect = document.getElementById('state');
const citySelect = document.getElementById('city');
const areaSelect = document.getElementById('area');

// Load subcategories when category changes
categorySelect.addEventListener('change', async function() {
    if (this.value) {
        const response = await fetch(`/api/subcategories?category_id=${this.value}`);
        const subcategories = await response.json();
        subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        subcategories.forEach(sub => {
            subcategorySelect.innerHTML += `<option value="${sub.id}">${sub.name}</option>`;
        });
    }
});

// Load states when country changes
countrySelect.addEventListener('change', async function() {
    if (this.value) {
        const response = await fetch(`/api/states?country_id=${this.value}`);
        const states = await response.json();
        stateSelect.innerHTML = '<option value="">Select State</option>';
        states.forEach(state => {
            stateSelect.innerHTML += `<option value="${state.id}">${state.name}</option>`;
        });
        citySelect.innerHTML = '<option value="">Select City</option>';
        areaSelect.innerHTML = '<option value="">Select Area</option>';
    }
});

// Load cities when state changes
stateSelect.addEventListener('change', async function() {
    if (this.value) {
        const response = await fetch(`/api/cities?state_id=${this.value}`);
        const cities = await response.json();
        citySelect.innerHTML = '<option value="">Select City</option>';
        cities.forEach(city => {
            citySelect.innerHTML += `<option value="${city.id}">${city.name}</option>`;
        });
        areaSelect.innerHTML = '<option value="">Select Area</option>';
    }
});

// Load areas when city changes
citySelect.addEventListener('change', async function() {
    if (this.value) {
        const response = await fetch(`/api/areas?city_id=${this.value}`);
        const areas = await response.json();
        areaSelect.innerHTML = '<option value="">Select Area</option>';
        areas.forEach(area => {
            areaSelect.innerHTML += `<option value="${area.id}">${area.name}</option>`;
        });
    }
});

// Initialize on page load
window.addEventListener('load', async function() {
    const categoryId = '{{ old("category_id") }}';
    const countryId = '{{ old("country_id") }}';

    if (categoryId) {
        const response = await fetch(`/api/subcategories?category_id=${categoryId}`);
        const subcategories = await response.json();
        subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        subcategories.forEach(sub => {
            const selected = '{{ old("subcategory_id") }}' == sub.id ? 'selected' : '';
            subcategorySelect.innerHTML += `<option value="${sub.id}" ${selected}>${sub.name}</option>`;
        });
    }

    if (countryId) {
        const response = await fetch(`/api/states?country_id=${countryId}`);
        const states = await response.json();
        stateSelect.innerHTML = '<option value="">Select State</option>';
        states.forEach(state => {
            const selected = '{{ old("state_id") }}' == state.id ? 'selected' : '';
            stateSelect.innerHTML += `<option value="${state.id}" ${selected}>${state.name}</option>`;
        });
    }
});
</script>
@endsection
