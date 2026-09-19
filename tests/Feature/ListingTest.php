<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Listing;
use App\Models\State;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create required location and category data
        $country = Country::factory()->create();
        $state = State::factory()->create(['country_id' => $country->id]);
        City::factory()->create(['state_id' => $state->id]);

        $category = Category::factory()->create();
        Subcategory::factory()->create(['category_id' => $category->id]);
    }

    public function test_user_can_create_listing()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('listings.store'), [
            'listing_type' => 'product',
            'title' => 'Test Listing',
            'description' => 'This is a detailed test listing description',
            'category_id' => Category::first()->id,
            'subcategory_id' => Subcategory::first()->id,
            'country_id' => Country::first()->id,
            'state_id' => State::first()->id,
            'city_id' => City::first()->id,
            'price' => 10000,
        ]);

        $this->assertDatabaseHas('listings', [
            'user_id' => $user->id,
            'title' => 'Test Listing',
        ]);
    }

    public function test_guest_cannot_create_listing()
    {
        $response = $this->post(route('listings.store'), [
            'listing_type' => 'product',
            'title' => 'Test',
            'description' => 'Test description',
            'category_id' => 1,
            'subcategory_id' => 1,
            'country_id' => 1,
            'state_id' => 1,
            'city_id' => 1,
            'price' => 1000,
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_listing_page_displays()
    {
        $listing = Listing::factory()->create();

        $response = $this->get(route('listings.show', $listing));

        $response->assertSuccessful();
        $response->assertViewHas('listing', $listing);
    }

    public function test_user_can_edit_own_listing()
    {
        $user = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user);
        $response = $this->put(route('listings.update', $listing), [
            'title' => 'Updated Title',
            'description' => 'Updated description for the listing',
            'category_id' => $listing->category_id,
            'subcategory_id' => $listing->subcategory_id,
            'country_id' => $listing->country_id,
            'state_id' => $listing->state_id,
            'city_id' => $listing->city_id,
            'status' => 'published',
        ]);

        $this->assertDatabaseHas('listings', [
            'id' => $listing->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_user_cannot_edit_other_listing()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $user1->id]);

        $this->actingAs($user2);
        $response = $this->put(route('listings.update', $listing), [
            'title' => 'Hacked Title',
            'description' => 'Hacked description',
            'category_id' => $listing->category_id,
            'subcategory_id' => $listing->subcategory_id,
            'country_id' => $listing->country_id,
            'state_id' => $listing->state_id,
            'city_id' => $listing->city_id,
            'status' => 'published',
        ]);

        $response->assertForbidden();
    }

    public function test_search_works()
    {
        Listing::factory(5)->create();

        $response = $this->get(route('search', ['q' => 'test']));

        $response->assertSuccessful();
        $response->assertViewHas('listings');
    }

    public function test_category_page_displays()
    {
        $category = Category::first();
        $listing = Listing::factory()->create(['category_id' => $category->id]);

        $response = $this->get(route('categories.show', $category));

        $response->assertSuccessful();
        $response->assertViewHas('listings');
    }

    public function test_city_page_displays()
    {
        $city = City::first();
        $listing = Listing::factory()->create(['city_id' => $city->id]);

        $response = $this->get(route('cities.show', $city));

        $response->assertSuccessful();
        $response->assertViewHas('listings');
    }
}
