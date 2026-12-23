<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StoryFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'category_id' => fn () => Category::firstOrCreate(['slug' => 'romance'], ['name' => 'Romance', 'photo' => 'c1', 'description' => 'Love stories'])->id, 'title' => fake()->sentence(), 'slug' => fake()->unique()->slug(), 'body' => fake()->paragraph(), 'excerpt' => fake()->sentence(), 'status' => 'draft', 'photo' => 'lake', 'minutes' => 1];
    }
}
