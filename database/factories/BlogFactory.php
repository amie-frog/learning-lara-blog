<?php

namespace Database\Factories;

use App\User;
use App\Categories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
     use HasFactory;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
          return [
        //
        'categories_id'=>Categories::factory(),
        'user_id'=>User::factory(),
        'title'=>$this->faker->sentence(),
        'slug'=>$this->faker->slug(),
        'intro'=>$this->faker->sentence(),
        'body'=>$this->faker->paragraph()
    ];
    }
}
