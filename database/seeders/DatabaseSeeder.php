<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\State;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create countries
        $india = Country::create([
            'name' => 'India',
            'code' => 'IN',
            'slug' => 'india',
        ]);

        // Create states
        $states = [
            'Maharashtra' => 'maharashtra',
            'Karnataka' => 'karnataka',
            'Delhi' => 'delhi',
            'Gujarat' => 'gujarat',
            'Tamil Nadu' => 'tamil-nadu',
            'Telangana' => 'telangana',
            'West Bengal' => 'west-bengal',
            'Rajasthan' => 'rajasthan',
        ];

        $stateRecords = [];
        foreach ($states as $name => $slug) {
            $stateRecords[$name] = State::create([
                'country_id' => $india->id,
                'name' => $name,
                'code' => substr($name, 0, 2),
                'slug' => $slug,
            ]);
        }

        // Create cities and areas
        $citiesData = [
            'Maharashtra' => [
                'Pune' => ['Katraj', 'Baner', 'Wakad', 'Hinjewadi', 'Kothrud', 'Hadapsar', 'Viman Nagar', 'Shivajinagar'],
                'Mumbai' => ['Andheri', 'Bandra', 'Powai', 'Borivali', 'Dadar', 'Fort'],
                'Nagpur' => ['Sitabuldi', 'Dharampeth', 'Ramdaspeth'],
            ],
            'Karnataka' => [
                'Bengaluru' => ['Whitefield', 'Koramangala', 'Indiranagar', 'Malleswaram', 'Banaswadi'],
                'Mysuru' => ['Vijaynagar', 'Kuvempunagar'],
            ],
            'Delhi' => [
                'Delhi' => ['Connaught Place', 'Dwarka', 'Rohini', 'Vasant Kunj'],
            ],
            'Gujarat' => [
                'Ahmedabad' => ['Paldi', 'Vastrapur', 'Bopal', 'Satellite'],
            ],
            'Tamil Nadu' => [
                'Chennai' => ['T. Nagar', 'Anna Nagar', 'Velachery', 'Adyar'],
            ],
            'Telangana' => [
                'Hyderabad' => ['Hitech City', 'Banjara Hills', 'Jubilee Hills', 'Gachibowli'],
            ],
            'West Bengal' => [
                'Kolkata' => ['Salt Lake', 'Ballygunge', 'New Alipore'],
            ],
            'Rajasthan' => [
                'Jaipur' => ['C Scheme', 'Bani Park', 'Malviya Nagar'],
            ],
        ];

        $cityRecords = [];
        $areaRecords = [];
        foreach ($citiesData as $stateName => $cities) {
            $state = $stateRecords[$stateName];
            foreach ($cities as $cityName => $areas) {
                $city = City::create([
                    'state_id' => $state->id,
                    'name' => $cityName,
                    'slug' => Str::slug($cityName),
                ]);
                $cityRecords[$cityName] = $city;

                foreach ($areas as $areaName) {
                    $areaRecords[$areaName] = Area::create([
                        'city_id' => $city->id,
                        'name' => $areaName,
                        'slug' => Str::slug($areaName),
                    ]);
                }
            }
        }

        // Create categories and subcategories
        $categoriesData = [
            'Electronics' => ['Laptops', 'Computers', 'Cameras', 'TVs', 'Gaming', 'Electronic Accessories'],
            'Mobiles' => ['Smartphones', 'Tablets', 'Mobile Accessories', 'Smartwatches'],
            'Vehicles' => ['Cars', 'Motorcycles', 'Bicycles', 'Commercial Vehicles', 'Spare Parts'],
            'Real Estate' => ['Apartments', 'Houses', 'Commercial', 'Land', 'Rooms'],
            'Home & Garden' => ['Furniture', 'Appliances', 'Decor', 'Tools', 'Garden'],
            'Services' => ['Home Services', 'Education', 'Health', 'Events', 'Other Services'],
            'Fashion' => ['Men', 'Women', 'Kids', 'Fashion Accessories', 'Footwear'],
            'Home & Appliances' => ['Refrigerator', 'Washing Machine', 'AC', 'Kitchen Appliances'],
            'Books & Education' => ['Books', 'Courses', 'Educational Material'],
            'Sports & Fitness' => ['Equipment', 'Gym Gear', 'Sports'],
        ];

        // Category icon mappings
        $categoryIcons = [
            'Electronics' => '💻',
            'Mobiles' => '📱',
            'Vehicles' => '🚗',
            'Real Estate' => '🏠',
            'Home & Garden' => '🪴',
            'Services' => '🛠️',
            'Fashion' => '👕',
            'Home & Appliances' => '🧊',
            'Books & Education' => '📚',
            'Sports & Fitness' => '🏋️',
        ];

        // Sample photos per category (stored in public storage)
        $sampleImages = [
            'Electronics' => ['sample-images/electronics_1.jpg', 'sample-images/electronics_2.jpg'],
            'Mobiles' => ['sample-images/mobiles_1.jpg', 'sample-images/mobiles_2.jpg'],
            'Vehicles' => ['sample-images/vehicles_1.jpg', 'sample-images/vehicles_2.jpg'],
            'Real Estate' => ['sample-images/real_estate_1.jpg', 'sample-images/real_estate_2.jpg'],
            'Home & Garden' => ['sample-images/home_garden_1.jpg', 'sample-images/home_garden_2.jpg'],
            'Services' => ['sample-images/services_1.jpg', 'sample-images/services_2.jpg'],
            'Fashion' => ['sample-images/fashion_1.jpg', 'sample-images/fashion_2.jpg'],
            'Home & Appliances' => ['sample-images/appliances_1.jpg', 'sample-images/appliances_2.jpg'],
            'Books & Education' => ['sample-images/books_1.jpg', 'sample-images/books_2.jpg'],
            'Sports & Fitness' => ['sample-images/sports_1.jpg', 'sample-images/sports_2.jpg'],
        ];

        $categoryRecords = [];
        $subcategoryRecords = [];
        foreach ($categoriesData as $categoryName => $subcategories) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'icon' => $categoryIcons[$categoryName] ?? '📦',
                'description' => 'Browse ' . $categoryName,
            ]);
            $categoryRecords[$categoryName] = $category;

            foreach ($subcategories as $subName) {
                $subcategoryRecords[$subName] = Subcategory::create([
                    'category_id' => $category->id,
                    'name' => $subName,
                    'slug' => Str::slug($subName),
                ]);
            }
        }

        // Create demo user
        $demoUser = User::create([
            'name' => 'Demo User',
            'email' => 'demo@marketnest.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create additional users
        User::factory(10)->create();

        // Create listings
        $listings = [];
        for ($i = 0; $i < 40; $i++) {
            $city = collect($cityRecords)->random();
            $category = collect($categoryRecords)->random();
            $subcategory = $category->subcategories()->inRandomOrder()->first();
            $state = $city->state;
            $country = $state->country;

            $title = Listing::factory()->make()->title;

            $listing = Listing::create([
                'user_id' => User::inRandomOrder()->first()->id,
                'category_id' => $category->id,
                'subcategory_id' => $subcategory->id,
                'country_id' => $country->id,
                'state_id' => $state->id,
                'city_id' => $city->id,
                'area_id' => collect($areaRecords)->random()->id,
                'listing_type' => (\Faker\Factory::create())->randomElement(['product', 'service']),
                'title' => $title,
                'slug' => Str::slug($title) . '-' . uniqid(),
                'description' => (\Faker\Factory::create())->paragraph(5),
                'price' => (\Faker\Factory::create())->randomElement(['product']) ? (\Faker\Factory::create())->numberBetween(1000, 100000) : null,
                'status' => 'published',
                'views_count' => (\Faker\Factory::create())->numberBetween(0, 500),
            ]);

            // Add matching sample photos
            $catName = $category->name;
            if (isset($sampleImages[$catName])) {
                $catPhotos = $sampleImages[$catName];
                $primaryImg = $catPhotos[$i % count($catPhotos)];
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $primaryImg,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);

                // Add secondary image
                $secondaryImg = $catPhotos[($i + 1) % count($catPhotos)];
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $secondaryImg,
                    'is_primary' => false,
                    'sort_order' => 2,
                ]);
            }

            $listings[] = $listing;
        }

        // Create some test listings for demo user
        $demoCities = ['Pune', 'Mumbai', 'Bengaluru'];
        foreach ($demoCities as $cityName) {
            $city = City::where('name', $cityName)->first();
            if ($city) {
                $category = collect($categoryRecords)->random();
                $subcategory = $category->subcategories()->inRandomOrder()->first();
                $state = $city->state;
                $country = $state->country;

                $title = (\Faker\Factory::create())->sentence(3);
                $demoListing = Listing::create([
                    'user_id' => $demoUser->id,
                    'category_id' => $category->id,
                    'subcategory_id' => $subcategory->id,
                    'country_id' => $country->id,
                    'state_id' => $state->id,
                    'city_id' => $city->id,
                    'area_id' => $city->areas()->inRandomOrder()->first()?->id,
                    'listing_type' => (\Faker\Factory::create())->randomElement(['product', 'service']),
                    'title' => $title,
                    'slug' => Str::slug($title) . '-' . uniqid(),
                    'description' => (\Faker\Factory::create())->paragraph(5),
                    'price' => (\Faker\Factory::create())->numberBetween(5000, 50000),
                    'status' => 'published',
                    'views_count' => (\Faker\Factory::create())->numberBetween(0, 300),
                ]);

                // Attach matching images for demo user listing
                $catName = $category->name;
                if (isset($sampleImages[$catName])) {
                    $catPhotos = $sampleImages[$catName];
                    ListingImage::create([
                        'listing_id' => $demoListing->id,
                        'image_path' => $catPhotos[0],
                        'is_primary' => true,
                        'sort_order' => 1,
                    ]);
                    ListingImage::create([
                        'listing_id' => $demoListing->id,
                        'image_path' => $catPhotos[1] ?? $catPhotos[0],
                        'is_primary' => false,
                        'sort_order' => 2,
                    ]);
                }
            }
        }
    }
}
