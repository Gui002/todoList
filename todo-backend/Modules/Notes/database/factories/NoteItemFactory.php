<?php

namespace Modules\Notes\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NoteItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Notes\Models\NoteItem::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'text' => fake()->sentence(4),
            'done' => fake()->boolean(30)
        ];
    }
}

