<?php

namespace Database\Factories;

use App\Blog;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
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
        'body' => $this->faker->paragraph,
        'user_id' => User::factory(),
        'blog_id' => Blog::factory(),
    ];
    }
}
