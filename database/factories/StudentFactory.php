<?php

namespace Database\Factories;

use App\Models\ClassRoom;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        $class = ClassRoom::inRandomOrder()->first() ?? ClassRoom::factory()->create();
        $section = Section::where('class_room_id', $class->id)->inRandomOrder()->first();

        // If no section exists for this class, create one
        if (!$section) {
            $section = Section::factory()->create(['class_room_id' => $class->id]);
        }

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'class_room_id' => $class->id,
            'section_id' => $section->id,
        ];
    }
}
