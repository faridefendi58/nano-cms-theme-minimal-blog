<?php

namespace Plugins\Blog\Database\Factories;

use App\Enums\MembershipStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Plugins\Blog\Enums\ArticleStatus;
use Plugins\Blog\Models\Article;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    protected $model = Article::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id'    => User::factory()->state([
                'role'              => Role::Author,
                'membership_status' => MembershipStatus::Inactive,
            ]),
            'title'        => fake()->sentence(6),
            'slug'         => fake()->unique()->slug(),
            'content'      => fake()->paragraphs(4, true),
            'excerpt'      => fake()->optional()->sentence(20),
            'is_premium'   => fake()->boolean(30),
            'status'       => ArticleStatus::Published,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
