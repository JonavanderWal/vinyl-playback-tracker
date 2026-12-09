<?php

namespace Database\Factories;

use App\Models\Listen;
use App\Models\Record;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listen>
 */
class ListenFactory extends Factory
{
    public function definition(): array
    {
        return [
            'record_id' => Record::factory(),
            'user_id' => fn (array $attributes) => Record::find($attributes['record_id'])->user_id,
            'recognized_title' => fake()->words(3, true),
            'recognized_artist' => fn (array $attributes) => Record::find($attributes['record_id'])->artist,
            'recognized_album' => fn (array $attributes) => Record::find($attributes['record_id'])->title,
            'listened_at' => fake()->dateTimeBetween('-3 months'),
        ];
    }
}
