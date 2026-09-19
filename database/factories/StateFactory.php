<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StateFactory extends Factory
{
    public function definition(): array
    {
        $name = (\Faker\Factory::create())->state();
        return [
            'country_id' => Country::factory(),
            'name' => $name,
            'code' => strtoupper(Str::random(2)),
            'slug' => Str::slug($name) . '-' . uniqid(),
        ];
    }
}
