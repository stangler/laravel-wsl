@extends('layouts.app')

@section('title', '記事一覧')

@section('content')
    <h1>記事一覧</h1>

    @if (count($articles) === 0)
        <p>記事なし</p>
    @else
        <ul>
            @foreach ($articles as $article)
                <li>
                    <a href="{{ route('articles.show', $article['id']) }}">{{ $article['title'] }}</a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
