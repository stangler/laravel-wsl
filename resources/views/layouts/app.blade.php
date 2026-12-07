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
        .field { margin-bottom: 16px; }
        .field label { display: block; font-weight: bold; margin-bottom: 4px; }
        .field input[type="text"], .field textarea { width: 100%; box-sizing: border-box; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font: inherit; }
        .is-invalid { border-color: #d32f2f; }
        .error-message { color: #d32f2f; font-size: 0.9rem; margin: 4px 0 0; }
        .alert-error { border: 1px solid #d32f2f; background: #fdecea; color: #d32f2f; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .alert-error ul { margin: 8px 0 0; padding-left: 20px; }
        .alert-success { border: 1px solid #2e7d32; background: #e8f5e9; color: #2e7d32; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
        .button-danger { background: #d32f2f; color: #fff; border: none; border-radius: 4px; padding: 8px 16px; font: inherit; cursor: pointer; }
        .article-table { width: 100%; border-collapse: collapse; }
        .article-table th, .article-table td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        .article-table th { background: #fafafa; }
        .badge { display: inline-block; border-radius: 4px; padding: 2px 8px; font-size: 0.85rem; }
        .badge-published { background: #e8f5e9; color: #2e7d32; }
        .badge-scheduled { background: #fff3e0; color: #ef6c00; }
        .badge-draft { background: #eeeeee; color: #616161; }
        .collection-demo { margin-top: 32px; border-top: 1px solid #ddd; padding-top: 16px; }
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
