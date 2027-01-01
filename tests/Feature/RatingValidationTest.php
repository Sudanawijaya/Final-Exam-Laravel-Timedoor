<?php

namespace Tests\Feature;

use Tests\TestCase;

class RatingValidationTest extends TestCase
{
    public function test_empty_rating_requires_all_identifiers_and_score(): void
    {
        $this->postJson('/ratings', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['user_id', 'author_id', 'book_id', 'rating'])
            ->assertJsonMissingValidationErrors('review');
    }

    public function test_score_and_review_boundaries(): void
    {
        foreach ([0, 11, 1.5] as $score) {
            $this->postJson('/ratings', ['rating' => $score, 'review' => str_repeat('a', 2001)])
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['rating', 'review']);
        }

        foreach ([1, 10] as $score) {
            $this->postJson('/ratings', ['rating' => $score, 'review' => str_repeat('a', 2000)])
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['user_id'])
                ->assertJsonMissingValidationErrors(['rating', 'review']);
        }
    }
}
