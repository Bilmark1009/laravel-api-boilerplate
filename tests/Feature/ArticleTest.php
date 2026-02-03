<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_list_articles()
    {
        $user = User::factory()->create();
        Article::factory()->count(3)->create();

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/articles');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_authenticated_user_can_create_article()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $data = [
            'title' => 'New Article',
            'slug' => 'new-article',
            'content' => 'Content here',
            'is_published' => true,
        ];

        $response = $this->postJson('/api/v1/articles', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'New Article');

        $this->assertDatabaseHas('articles', ['slug' => 'new-article']);
    }

    public function test_guest_cannot_create_article()
    {
        $data = Article::factory()->make()->toArray();
        $response = $this->postJson('/api/v1/articles', $data);
        $response->assertStatus(401); // Global exception handler handles Unauthenticated -> 401
    }
}
