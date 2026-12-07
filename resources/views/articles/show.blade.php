@extends('layouts.app')

@section('title', $article->title)

@section('content')
    @if (session('status'))
        <p class="alert-success">{{ session('status') }}</p>
    @endif

    <x-card>
        <x-slot:title>{{ $article->title }}</x-slot:title>

        <p>{!! $article->body !!}</p>
        <p>エスケープ表示: {{ $article->body }}</p>
    </x-card>

    <p>
        公開日時:
        @if ($article->published_at === null)
            未公開
        @else
            {{ $article->published_at->format('Y-m-d H:i') }}
        @endif
    </p>

    <p>
        <a href="{{ route('articles.edit', $article) }}">編集する</a> /
        <a href="{{ route('articles.index') }}">一覧へ戻る</a>
    </p>

    {{-- 削除は確認ダイアログを挟むPOSTフォームで行う --}}
    <form method="POST" action="{{ route('articles.destroy', $article) }}"
          onsubmit="return confirm('本当に削除しますか？');">
        @csrf
        @method('DELETE')
        <button type="submit" class="button-danger">削除する</button>
    </form>
@endsection
