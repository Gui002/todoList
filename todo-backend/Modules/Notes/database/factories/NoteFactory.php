<?php

namespace Modules\Notes\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Notes\Models\Note::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'body' => fake()->paragraph(2, true),
            'color' => fake()->randomElement(['pink', 'blue']),
            'due_at' => fake()->optional(0.6)->dateTimeBetween('-1 week', '+3 weeks')
        ];
    }
}

