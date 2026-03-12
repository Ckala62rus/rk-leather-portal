<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Feature тесты для API новостей
 * 
 * Тестирует HTTP endpoints для работы с новостями
 */
class NewsApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    /**
     * Тест получения списка новостей
     * 
     * @return void
     */
    public function test_can_get_news_list(): void
    {
        NewsCategory::factory()->create();
        News::factory()->count(5)->create();

        $response = $this->getJson('/api/v1/news');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'news',
                    'pagination'
                ]
            ]);
    }

    /**
     * Тест создания новости
     * 
     * @return void
     */
    public function test_can_create_news(): void
    {
        $category = NewsCategory::factory()->create();

        $response = $this->postJson('/api/v1/news', [
            'title' => 'Новая новость',
            'content' => 'Содержание новой новости для тестирования API',
            'category_id' => $category->id,
            'is_published' => true,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => true
            ]);

        $this->assertDatabaseHas('news', [
            'title' => 'Новая новость',
            'category_id' => $category->id,
        ]);
    }

    /**
     * Тест валидации при создании новости
     * 
     * @return void
     */
    public function test_news_creation_requires_title_and_content(): void
    {
        $response = $this->postJson('/api/v1/news', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'content']);
    }
}
