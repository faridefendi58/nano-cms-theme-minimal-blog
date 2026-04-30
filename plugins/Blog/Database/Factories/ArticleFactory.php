<?php

namespace Plugins\Blog\Database\Factories;

use App\Enums\MembershipStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Plugins\Blog\Enums\ArticleStatus;
use Plugins\Blog\Models\Article;
use Plugins\Blog\Models\Category;
use Plugins\Blog\Models\Tag;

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
            'category_id'  => Category::factory(),
            'title'        => fake()->sentence(6),
            'slug'         => fake()->unique()->slug(),
            'content'      => fake()->paragraphs(4, true),
            'excerpt'      => fake()->optional(0.8)->sentence(20),
            'is_premium'   => fake()->boolean(30),
            'status'       => ArticleStatus::Published,
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * Attach 1-3 random tags after the article is created.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Article $article): void {
            $tags = Tag::factory(fake()->numberBetween(1, 3))->create();
            $article->tags()->attach($tags->pluck('id'));
        });
    }
}
