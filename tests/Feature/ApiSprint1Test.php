<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiSprint1Test extends TestCase
{
    use RefreshDatabase;

    public function test_articles_index_returns_seeded_data(): void
    {
        $response = $this->getJson('/api/articles');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'description', 'cost', 'stock']
                ],
            ]);
    }

    public function test_articles_can_be_created(): void
    {
        $response = $this->postJson('/api/articles', [
            'name' => 'Producto nuevo',
            'description' => 'Descripción de prueba',
            'cost' => 19.99,
            'stock' => 10,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Producto nuevo');
    }

    public function test_missing_article_returns_not_found(): void
    {
        $response = $this->getJson('/api/articles/999999');

        $response->assertNotFound();
    }
}
