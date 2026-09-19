<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'listing_type' => 'required|in:product,service',
            'title' => 'required|string|min:5|max:150',
            'description' => 'required|string|min:20|max:5000',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
            'area_id' => 'nullable|exists:areas,id',
            'price' => 'nullable|numeric|min:0|max:999999999',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for your listing.',
            'title.min' => 'Title must be at least 5 characters.',
            'description.required' => 'Please provide a detailed description.',
            'description.min' => 'Description must be at least 20 characters.',
            'category_id.required' => 'Please select a category.',
            'city_id.required' => 'Please select a city.',
            'images.*.mimes' => 'Images must be in jpg, jpeg, png, or webp format.',
            'images.*.max' => 'Each image must not exceed 5MB.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if subcategory belongs to selected category
            $subcategory = \App\Models\Subcategory::find($this->subcategory_id);
            if ($subcategory && $subcategory->category_id != $this->category_id) {
                $validator->errors()->add('subcategory_id', 'The selected subcategory does not belong to the selected category.');
            }

            // Check if state belongs to selected country
            $state = \App\Models\State::find($this->state_id);
            if ($state && $state->country_id != $this->country_id) {
                $validator->errors()->add('state_id', 'The selected state does not belong to the selected country.');
            }

            // Check if city belongs to selected state
            $city = \App\Models\City::find($this->city_id);
            if ($city && $city->state_id != $this->state_id) {
                $validator->errors()->add('city_id', 'The selected city does not belong to the selected state.');
            }

            // Check if area belongs to selected city
            if ($this->area_id) {
                $area = \App\Models\Area::find($this->area_id);
                if ($area && $area->city_id != $this->city_id) {
                    $validator->errors()->add('area_id', 'The selected area does not belong to the selected city.');
                }
            }
        });
    }
}
