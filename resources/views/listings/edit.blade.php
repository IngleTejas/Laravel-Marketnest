@extends('layout')

@section('title', 'Edit Listing - MarketNest')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Edit Listing</h1>

    <form action="{{ route('listings.update', $listing) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-8">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Title *</label>
            <input type="text" name="title" value="{{ old('title', $listing->title) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
            @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Description *</label>
            <textarea name="description" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" rows="6" required>{{ old('description', $listing->description) }}</textarea>
            @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Category *</label>
                <select name="category_id" id="category" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $listing->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Subcategory *</label>
                <select name="subcategory_id" id="subcategory" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    <option value="{{ $listing->subcategory_id }}" selected>{{ $listing->subcategory->name }}</option>
                </select>
                @error('subcategory_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Country *</label>
                <select name="country_id" id="country" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}" {{ $listing->country_id == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">State *</label>
                <select name="state_id" id="state" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    @foreach($states as $state)
                        <option value="{{ $state->id }}" {{ $listing->state_id == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">City *</label>
                <select name="city_id" id="city" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ $listing->city_id == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Area</label>
                <select name="area_id" id="area" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600">
                    <option value="">Select Area</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" {{ $listing->area_id == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Price</label>
            <input type="number" name="price" value="{{ old('price', $listing->price) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" step="0.01">
            @error('price') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Status</label>
            <select name="status" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600">
                <option value="draft" {{ $listing->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ $listing->status == 'published' ? 'selected' : '' }}>Published</option>
                <option value="sold" {{ $listing->status == 'sold' ? 'selected' : '' }}>Sold</option>
                <option value="inactive" {{ $listing->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Add More Images</label>
            <input type="file" name="images[]" multiple accept="image/*" class="w-full">
            <p class="text-sm text-gray-600 mt-2">Accepted formats: jpg, jpeg, png, webp (Max 5MB each)</p>
        </div>

        <div class="flex gap-4 items-center">
            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700">Update Listing</button>
            <a href="{{ route('listings.show', $listing) }}" class="bg-gray-300 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-400">Cancel</a>
            <button type="button" onclick="if(confirm('Are you sure you want to delete this listing?')) { document.getElementById('delete-listing-form').submit(); }" class="ml-auto bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700">Delete</button>
        </div>
    </form>

    <form id="delete-listing-form" action="{{ route('listings.destroy', $listing) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
const categorySelect = document.getElementById('category');
const subcategorySelect = document.getElementById('subcategory');
const countrySelect = document.getElementById('country');
const stateSelect = document.getElementById('state');
const citySelect = document.getElementById('city');
const areaSelect = document.getElementById('area');

categorySelect?.addEventListener('change', async function() {
    if (this.value) {
        const response = await fetch(`/api/subcategories?category_id=${this.value}`);
        const subcategories = await response.json();
        subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        subcategories.forEach(sub => {
            subcategorySelect.innerHTML += `<option value="${sub.id}">${sub.name}</option>`;
        });
    }
});

countrySelect?.addEventListener('change', async function() {
    if (this.value) {
        const response = await fetch(`/api/states?country_id=${this.value}`);
        const states = await response.json();
        stateSelect.innerHTML = '<option value="">Select State</option>';
        states.forEach(state => {
            stateSelect.innerHTML += `<option value="${state.id}">${state.name}</option>`;
        });
        citySelect.innerHTML = '<option value="">Select City</option>';
        if (areaSelect) areaSelect.innerHTML = '<option value="">Select Area</option>';
    }
});

stateSelect?.addEventListener('change', async function() {
    if (this.value) {
        const response = await fetch(`/api/cities?state_id=${this.value}`);
        const cities = await response.json();
        citySelect.innerHTML = '<option value="">Select City</option>';
        cities.forEach(city => {
            citySelect.innerHTML += `<option value="${city.id}">${city.name}</option>`;
        });
        if (areaSelect) areaSelect.innerHTML = '<option value="">Select Area</option>';
    }
});

citySelect?.addEventListener('change', async function() {
    if (this.value && areaSelect) {
        const response = await fetch(`/api/areas?city_id=${this.value}`);
        const areas = await response.json();
        areaSelect.innerHTML = '<option value="">Select Area</option>';
        areas.forEach(area => {
            areaSelect.innerHTML += `<option value="${area.id}">${area.name}</option>`;
        });
    }
});
</script>
@endsection
