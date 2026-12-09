<?php

namespace Database\Factories;

use App\Models\Record;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Record>
 */
class RecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->words(2, true),
            'artist' => fake()->name(),
            'release_year' => fake()->numberBetween(1955, 2024),
            'genre' => fake()->randomElement(['Pop', 'Rock', 'Jazz', 'Soul', 'Hiphop']),
            'condition' => fake()->randomElement(array_keys(Record::CONDITIONS)),
        ];
    }
}
