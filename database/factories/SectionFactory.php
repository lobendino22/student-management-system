<?php

namespace Database\Factories;

use App\Models\ClassRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

class SectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Section ' . $this->faker->randomElement(['A', 'B', 'C']),
            'class_room_id' => ClassRoom::inRandomOrder()->first()?->id ?? ClassRoom::factory(),
        ];
    }
}
