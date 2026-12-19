<?php

namespace Modules\Notes\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FolderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Notes\Models\Folder::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(2, true),
            'color' => fake()->randomElement(['blue', 'red', 'yellow', 'purple'])
        ];
    }
}

