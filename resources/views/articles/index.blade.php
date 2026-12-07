@extends('layouts.app')

@section('title', '記事一覧')

@section('content')
    <h1>記事一覧（公開済みのみ）</h1>

    <p>
        <a href="{{ route('articles.create') }}">新規作成</a> /
        <a href="{{ route('articles.all') }}">管理用（すべて）</a>
    </p>

    @if (count($articles) === 0)
        <p>公開済みの記事なし</p>
    @else
        <ul>
            @foreach ($articles as $article)
                <li>
                    <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                    <small>（{{ $article->published_at->format('Y-m-d H:i') }} 公開）</small>
                </li>
            @endforeach
        </ul>
    @endif

    {{-- コレクション操作（map / filter）の例 --}}
    <section class="collection-demo">
        <h2>コレクション操作の例</h2>

        <h3>map：公開済み記事のタイトル一覧を配列にする</h3>
        @php
            $titles = $articles->map(fn (App\Models\Article $article) => $article->title)->all();
        @endphp
        <ul>
            @foreach ($titles as $title)
                <li>{{ $title }}</li>
            @endforeach
        </ul>

        <h3>filter：本文が30文字以上の記事だけを取り出す</h3>
        @php
            $longBodies = $articles->filter(
                fn (App\Models\Article $article) => mb_strlen($article->body) >= 30
            );
        @endphp
        <p>{{ $longBodies->count() }} 件 / 全 {{ $articles->count() }} 件</p>
        <ul>
            @foreach ($longBodies as $article)
                <li>{{ $article->title }}（{{ mb_strlen($article->body) }} 文字）</li>
            @endforeach
        </ul>
    </section>
@endsection
