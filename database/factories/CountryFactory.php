<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CountryFactory extends Factory
{
    public function definition(): array
    {
        $name = (\Faker\Factory::create())->unique()->country();
        return [
            'name' => $name,
            'code' => strtoupper(Str::random(2)),
            'slug' => Str::slug($name) . '-' . uniqid(),
        ];
    }
}
