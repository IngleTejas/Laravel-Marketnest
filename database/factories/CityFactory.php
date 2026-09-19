<?php

namespace Database\Factories;

use App\Models\State;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CityFactory extends Factory
{
    public function definition(): array
    {
        $name = (\Faker\Factory::create())->city();
        return [
            'state_id' => State::factory(),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . uniqid(),
        ];
    }
}
