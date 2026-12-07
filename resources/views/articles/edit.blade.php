@extends('layouts.app')

@section('title', '記事編集')

@section('content')
    <h1>記事編集</h1>

    {{-- バリデーションエラーの一覧（件数と各項目のメッセージ） --}}
    @if ($errors->any())
        <div class="alert-error">
            <p>入力内容に {{ $errors->count() }} 件のエラーがあります。</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('articles.update', $article) }}">
        @csrf
        @method('PATCH')

        <div class="field">
            <label for="title">タイトル</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $article->title) }}"
                class="@error('title') is-invalid @enderror"
            >
            @error('title')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="body">本文</label>
            <textarea
                id="body"
                name="body"
                rows="6"
                class="@error('body') is-invalid @enderror"
            >{{ old('body', $article->body) }}</textarea>
            @error('body')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="published_at">公開日時（空欄なら未公開）</label>
            <input
                type="datetime-local"
                id="published_at"
                name="published_at"
                value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}"
                class="@error('published_at') is-invalid @enderror"
            >
            @error('published_at')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">更新する</button>
    </form>

    <p>
        <a href="{{ route('articles.show', $article) }}">詳細へ戻る</a> /
        <a href="{{ route('articles.index') }}">一覧へ戻る</a>
    </p>
@endsection
