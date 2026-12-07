<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * 公開済みの記事だけを表示する一覧。
     */
    public function index(): View
    {
        $articles = Article::published()
            ->orderBy('published_at', 'desc')
            ->get();

        return view('articles.index', ['articles' => $articles]);
    }

    /**
     * 管理用の全件一覧。公開済みかどうかを区別して表示する。
     */
    public function all(): View
    {
        $articles = Article::orderByDesc('published_at')->get();

        return view('articles.all', ['articles' => $articles]);
    }

    public function create(): View
    {
        return view('articles.create');
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        // $fillable にある属性だけが代入される。title / body / published_at 以外の
        // キーがリクエストに混ざっていてもここでは保存されない。
        $article = Article::create($request->validated());

        return redirect()->route('articles.show', $article)
            ->with('status', '記事を保存しました');
    }

    public function show(Article $article): View
    {
        return view('articles.show', ['article' => $article]);
    }

    public function edit(Article $article): View
    {
        return view('articles.edit', ['article' => $article]);
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->validated());

        return redirect()->route('articles.show', $article)
            ->with('status', '記事を更新しました');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('articles.index')
            ->with('status', '記事を削除しました');
    }
}
