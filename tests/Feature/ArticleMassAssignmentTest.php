<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ArticleMassAssignmentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_create_ignores_attributes_that_are_not_fillable(): void
    {
        $article = Article::create([
            'title' => 'マスアサインメント',
            'body' => '本文',
            'id' => 9999,
            'created_at' => '2000-01-01 00:00:00',
        ]);

        $this->assertNotSame(9999, $article->id);
        $this->assertNotSame('2000-01-01 00:00:00', $article->created_at->format('Y-m-d H:i:s'));
        $this->assertDatabaseHas('articles', ['title' => 'マスアサインメント']);
    }

    public function test_update_ignores_attributes_that_are_not_fillable(): void
    {
        $article = Article::factory()->create(['title' => '元のタイトル']);

        $article->update([
            'title' => '新しいタイトル',
            'id' => 9999,
        ]);

        $this->assertNotSame(9999, $article->id);
        $this->assertSame('新しいタイトル', $article->fresh()->title);
    }

    public function test_request_with_a_not_fillable_key_does_not_store_it(): void
    {
        $response = $this->post(route('articles.store'), [
            'title' => '外部キー付き',
            'body' => '本文',
            'id' => 9999,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('articles', ['id' => 9999]);
    }
}
