<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\Comment;
use App\Models\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'comment' => fake()->sentence(),
            'blog_id' => Blog::factory(),
            'status_id' => Status::idFor(Comment::class, Status::COMMENT_PENDING),
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status_id' => Status::idFor(Comment::class, Status::COMMENT_PUBLISHED),
        ]);
    }
}
