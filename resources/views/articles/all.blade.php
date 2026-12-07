@extends('layouts.app')

@section('title', '記事管理（すべて）')

@section('content')
    <h1>記事管理（公開済み・未来公開・未公開をすべて表示）</h1>

    <p>
        <a href="{{ route('articles.index') }}">公開済みのみの一覧へ</a> /
        <a href="{{ route('articles.create') }}">新規作成</a>
    </p>

    @if (count($articles) === 0)
        <p>記事なし</p>
    @else
        <table class="article-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>タイトル</th>
                    <th>公開日時</th>
                    <th>状態</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr>
                        <td>{{ $article->id }}</td>
                        <td>
                            <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                        </td>
                        <td>
                            {{ $article->published_at?->format('Y-m-d H:i') ?? '—' }}
                        </td>
                        <td>
                            @if ($article->published_at === null)
                                <span class="badge badge-draft">未公開</span>
                            @elseif ($article->published_at->isFuture())
                                <span class="badge badge-scheduled">公開予定</span>
                            @else
                                <span class="badge badge-published">公開済み</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('articles.edit', $article) }}">編集</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
