<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id'    => \App\Models\User::factory(),
            'title'        => fake()->sentence(6),
            'slug'         => fake()->unique()->slug(),
            'content'      => fake()->paragraphs(4, true),
            'excerpt'      => fake()->optional()->sentence(20),
            'is_premium'   => fake()->boolean(30),
            'status'       => \App\Enums\ArticleStatus::Published,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
