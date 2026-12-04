<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Articles</title>
    <style>
        body { font-family: sans-serif; margin: 0; color: #222; }
        header { background: #ff2d20; padding: 12px 24px; }
        header a { color: #fff; font-weight: bold; text-decoration: none; }
        main { max-width: 720px; margin: 24px auto; padding: 0 16px; }
        footer { text-align: center; color: #888; padding: 24px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 16px; }
    </style>
</head>
<body>
    <header><a href="{{ route('articles.index') }}">Articles</a></header>
    <main>
        @yield('content')
    </main>
    <footer>laravel-wsl</footer>
</body>
</html>
