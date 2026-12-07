<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PublishedScopeTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_scope_includes_articles_published_in_the_past(): void
    {
        Article::factory()->published()->create(['title' => '公開済みの記事']);

        $this->assertSame(
            ['公開済みの記事'],
            Article::published()->pluck('title')->all()
        );
    }

    public function test_scope_excludes_articles_scheduled_for_the_future(): void
    {
        Article::factory()->scheduled()->create(['title' => '公開予定の記事']);

        $this->assertSame([], Article::published()->pluck('title')->all());
    }

    public function test_scope_excludes_articles_without_a_published_at(): void
    {
        Article::factory()->unpublished()->create(['title' => '未公開の記事']);

        $this->assertSame([], Article::published()->pluck('title')->all());
    }

    public function test_scope_orders_by_published_at_descending(): void
    {
        Article::factory()->create(['title' => '古い公開', 'published_at' => now()->subDays(3)]);
        Article::factory()->create(['title' => '新しい公開', 'published_at' => now()->subHour()]);

        $this->assertSame(
            ['新しい公開', '古い公開'],
            Article::published()->orderBy('published_at', 'desc')->pluck('title')->all()
        );
    }

    public function test_scope_includes_an_article_published_at_the_current_time(): void
    {
        $this->freezeTime();

        Article::factory()->create(['title' => 'ちょうど現在時刻', 'published_at' => now()]);

        $this->assertSame(
            ['ちょうど現在時刻'],
            Article::published()->pluck('title')->all()
        );
    }

    public function test_scope_excludes_an_article_published_one_second_in_the_future(): void
    {
        $this->freezeTime();

        Article::factory()->create(['title' => '1秒後の公開', 'published_at' => now()->addSecond()]);

        $this->assertSame([], Article::published()->pluck('title')->all());
    }

    public function test_published_list_shows_only_published_articles(): void
    {
        Article::factory()->published()->create(['title' => '公開済みの記事']);
        Article::factory()->scheduled()->create(['title' => '公開予定の記事']);
        Article::factory()->unpublished()->create(['title' => '未公開の記事']);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('公開済みの記事')
            ->assertDontSee('公開予定の記事')
            ->assertDontSee('未公開の記事');
    }

    public function test_admin_list_shows_every_article(): void
    {
        Article::factory()->published()->create(['title' => '公開済みの記事']);
        Article::factory()->scheduled()->create(['title' => '公開予定の記事']);
        Article::factory()->unpublished()->create(['title' => '未公開の記事']);

        $this->get(route('articles.all'))
            ->assertOk()
            ->assertSee('公開済みの記事')
            ->assertSee('公開予定の記事')
            ->assertSee('未公開の記事');
    }
}
