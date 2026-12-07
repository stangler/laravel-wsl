<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ArticleCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creating_an_article_stores_it_and_shows_it_in_the_published_list(): void
    {
        $response = $this->post(route('articles.store'), [
            'title' => 'Eloquent基礎',
            'body' => 'マスアサインメントで保存する',
            'published_at' => now()->subHour()->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect(route('articles.show', Article::first()));
        $this->assertDatabaseHas('articles', ['title' => 'Eloquent基礎']);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Eloquent基礎');
    }

    public function test_updating_an_article_reflects_the_change_in_the_list(): void
    {
        $article = Article::factory()->published()->create(['title' => '古いタイトル']);

        $response = $this->patch(route('articles.update', $article), [
            'title' => '新しいタイトル',
            'body' => '更新された本文',
        ]);

        $response->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => '新しいタイトル',
            'body' => '更新された本文',
        ]);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('新しいタイトル')
            ->assertDontSee('古いタイトル');
    }

    public function test_deleting_an_article_removes_it_from_the_list(): void
    {
        $article = Article::factory()->published()->create(['title' => '消す記事']);

        $response = $this->delete(route('articles.destroy', $article));

        $response->assertRedirect(route('articles.index'));
        $this->assertModelMissing($article);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertDontSee('消す記事');
    }

    public function test_creating_an_article_requires_a_title_and_a_body(): void
    {
        $response = $this->post(route('articles.store'), []);

        $response->assertSessionHasErrors(['title', 'body']);
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_creating_an_article_rejects_a_title_longer_than_100_characters(): void
    {
        $response = $this->post(route('articles.store'), [
            'title' => str_repeat('あ', 101),
            'body' => '本文',
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('articles', 0);
    }
}
