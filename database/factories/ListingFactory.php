<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ListingFactory extends Factory
{
    public function definition(): array
    {
        $listingType = (\Faker\Factory::create())->randomElement(['product', 'service']);
        $title = $this->generateTitle($listingType);

        $category = Category::inRandomOrder()->first() ?? Category::factory()->create();
        $subcategory = Subcategory::where('category_id', $category->id)->inRandomOrder()->first()
            ?? Subcategory::factory()->create(['category_id' => $category->id]);

        $country = Country::inRandomOrder()->first() ?? Country::factory()->create();
        $state = State::where('country_id', $country->id)->inRandomOrder()->first()
            ?? State::factory()->create(['country_id' => $country->id]);
        $city = City::where('state_id', $state->id)->inRandomOrder()->first()
            ?? City::factory()->create(['state_id' => $state->id]);

        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory()->create()->id,
            'category_id' => $category->id,
            'subcategory_id' => $subcategory->id,
            'country_id' => $country->id,
            'state_id' => $state->id,
            'city_id' => $city->id,
            'area_id' => null,
            'listing_type' => $listingType,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . uniqid(),
            'description' => (\Faker\Factory::create())->paragraph(5),
            'price' => $listingType === 'product' ? (\Faker\Factory::create())->numberBetween(1000, 100000) : null,
            'status' => 'published',
            'views_count' => (\Faker\Factory::create())->numberBetween(0, 500),
        ];
    }

    private function generateTitle($type): string
    {
        $productTitles = [
            'MacBook Air M2 13-inch',
            'iPhone 15 128GB',
            'Samsung Galaxy S24',
            'iPad Pro 12.9-inch',
            'Sony WH-1000XM5 Headphones',
            'Dell XPS 15 Laptop',
            'Gaming PC RTX 4060',
            'Royal Enfield Classic 350',
            'Honda Activa 125',
            'Wooden Study Table',
            'Office Chair Ergonomic',
            'Double Bed Mattress',
            '2 BHK Apartment for Rent',
            'Studio Apartment',
            'Industrial Space',
        ];

        $serviceTitles = [
            'Professional Web Development Service',
            'UI/UX Design Services',
            'SEO and Digital Marketing',
            'Home Renovation Services',
            'Plumbing and Repair',
            'Personal Fitness Coaching',
            'Online Tutoring for Mathematics',
            'Professional Photography Service',
            'Graphic Design Services',
            'Content Writing and Copywriting',
        ];

        $titles = $type === 'product' ? $productTitles : $serviceTitles;
        return $titles[array_rand($titles)];
    }
}
