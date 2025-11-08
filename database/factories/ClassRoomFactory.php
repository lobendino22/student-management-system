<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClassRoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Grade ' . $this->faker->numberBetween(201, 206),
        ];
    }
}
