<?php

namespace App\Models;

use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    /**
     * 一括代入（マスアサインメント）を許可する属性。
     *
     * ここに無い属性は create() / update() に渡しても保存されない。
     * 対になる $guarded は「禁止する属性」を指定する方式なので、新しい属性を
     * 追加したときに黙って通ってしまう。許可する列を明示する $fillable の方が安全。
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'body',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * 公開済みの記事だけを取り出すスコープ。
     *
     * published_at が null（未公開）ではなく、現在時刻以前のものだけを対象にする。
     * スコープは呼び出したクエリにだけ効く（例: Article::published()->orderBy('published_at', 'desc')）ため、
     * 管理画面などで全件を取りたいときはスコープを使わずにクエリを書く。
     *
     * @param  Builder<Article>  $query
     * @return Builder<Article>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
