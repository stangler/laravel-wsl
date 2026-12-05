# Laravel 学習リポジトリ（WSL環境）

Laravel 学び直し用のリポジトリです。WSL 上の環境構築手順と、学習ダッシュボードで進めた内容のメモをここに残します。あとから見直して復習するための記録です。

- 学習の進め方：ダッシュボードのモジュール順に、1日1時間ペースを目安
- 進捗サマリ：**4 / 14 モジュール完了**（フェーズ1 進行中）

---

## 学習メモ

モジュールごとに「やったこと」「Rails との違い」「つまずいた点」を残します。新しいモジュールが終わるたびに、下に追記していきます。

### 1. 環境構築と全体像 — 2026-12-02 ✅ 完了

**やったこと**

- WSL2（Ubuntu 22.04）上で、導入済みの mise を使い、PHP 8.3 をソースからビルドしてインストール
- すでに Ubuntu に導入されていた Composer を使い、Laravel プロジェクトを作成
- tinker で User モデルを1件作成し、取得・削除まで行った（詳細は下の「手を動かす課題」）
- `php artisan serve` で開発サーバーを起動し、ウェルカムページの表示を確認

**Rails との違いメモ**

- バージョン管理まわりは、rbenv のような役割を mise が、gem/Bundler の役割を Composer が担う
- `php artisan` が Rails の `rails` / `rake` コマンドに相当する

**つまずいた点・注意点**

- `apt update` を忘れるとパッケージが 404 Not Found で取得できない
- PHP 拡張（mbstring、openssl、pdo、xml、curl、zip など）は、依存ライブラリを入れておけばビルド時に有効になる。確認は `php -m`

#### 手を動かす課題：tinker で User モデルを1件作って取得する

**前提条件**

- `.env` の DB 設定が完了していること
- `php artisan migrate` で `users` テーブルが作成済みであること

**1. Tinker を起動**

```bash
php artisan tinker
```

**2. User を 1 件作成**

方法 A: `create` を使う

```php
$user = App\Models\User::create([
    'name'     => 'Test User',
    'email'    => 'test@example.com',
    'password' => bcrypt('password'),
]);
```

方法 B: Factory を使う（Laravel 8+）

```php
$user = App\Models\User::factory()->create([
    'email' => 'test@example.com',
]);
```

**3. 作成した User を取得・確認**

```php
// 最初の1件を取得して配列で確認
App\Models\User::first()->toArray();

// 全件取得
App\Models\User::all();
```

**4. User を削除**

```php
$user = App\Models\User::first();
$user->delete();
```

**5. 削除を確認**

```php
App\Models\User::count(); // 0 なら空
```

**6. Tinker を終了**

```php
exit
```

### 2. ルーティングとコントローラ — 2026-12-03 ✅ 完了

**やったこと**

- `routes/web.php` に `Route::resource('articles', ArticleController::class)` を追加し、記事CRUDの7ルートを一括定義
- `php artisan make:controller ArticleController` でコントローラを生成
- `php artisan route:list` で7つのルートが正しく定義されていることを確認
- ブラウザで `/articles`、`/articles/create`、`/articles/1`、`/articles/1/edit` にアクセスし、各アクションが呼ばれることを確認

**Rails との違いメモ**

- Laravel の `Route::resource()` は Rails の `resources` に相当するが、コントローラクラスを第2引数に渡す必要がある
- Laravel のルートファイルは `routes/web.php`、Rails は `config/routes.rb`
- Laravel の `route()` ヘルパは Rails の `article_path` / `articles_path` に相当する
- Laravel の暗黙的ルートモデルバインディングは、コントローラの引数に型ヒントでモデルを指定すると自動的に解決される

**つまずいた点・注意点**

- `Route::resource()` を書いただけではコントローラが存在しないため、`php artisan route:list` が `ReflectionException` を出す。先に `php artisan make:controller` を実行する必要がある
- コントローラの名前空間は `App\Http\Controllers` でなければならない

#### 手を動かす課題：記事CRUDのルートを Route::resource で定義し、php artisan route:list で確認する

**1. routes/web.php に resource ルートを追加**

```php
<?php

use Illuminate\Support\Facades\Route;

Route::resource('articles', App\Http\Controllers\ArticleController::class);
```

**2. コントローラを生成**

```bash
php artisan make:controller ArticleController
```

**3. ルート一覧を確認**

```bash
php artisan route:list
```

以下の7ルートが表示されることを確認する。

| HTTPメソッド | URL | アクション | ルート名 |
|---|---|---|---|
| GET | `/articles` | `index` | `articles.index` |
| GET | `/articles/create` | `create` | `articles.create` |
| POST | `/articles` | `store` | `articles.store` |
| GET | `/articles/{article}` | `show` | `articles.show` |
| GET | `/articles/{article}/edit` | `edit` | `articles.edit` |
| PUT/PATCH | `/articles/{article}` | `update` | `articles.update` |
| DELETE | `/articles/{article}` | `destroy` | `articles.destroy` |

**4. コントローラに7つのアクションを実装**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        return '記事一覧ページ';
    }

    public function create()
    {
        return '記事作成フォーム';
    }

    public function store(Request $request)
    {
        return '記事を保存しました';
    }

    public function show(string $id)
    {
        return '記事詳細: ID = ' . $id;
    }

    public function edit(string $id)
    {
        return '記事編集フォーム: ID = ' . $id;
    }

    public function update(Request $request, string $id)
    {
        return '記事を更新しました: ID = ' . $id;
    }

    public function destroy(string $id)
    {
        return '記事を削除しました: ID = ' . $id;
    }
}
```

**5. ブラウザで動作確認**

```bash
php artisan serve
```

- `http://127.0.0.1:8000/articles` → "記事一覧ページ"
- `http://127.0.0.1:8000/articles/create` → "記事作成フォーム"
- `http://127.0.0.1:8000/articles/1` → "記事詳細: ID = 1"
- `http://127.0.0.1:8000/articles/1/edit` → "記事編集フォーム: ID = 1"

#### Laravel と Rails の対応表

| 項目 | Laravel | Rails |
|---|---|---|
| resourceルート定義 | `Route::resource('articles', ...)` | `resources :articles` |
| コントローラ生成 | `php artisan make:controller` | `rails generate controller` |
| ルート確認 | `php artisan route:list` | `rails routes` |
| 開発サーバー起動 | `php artisan serve` | `rails server` |
| ルートヘルパ | `route('articles.show', $article)` | `article_path(@article)` |
| URLパラメータ取得 | `show(string $id)` 引数で受け取る | `params[:id]` |

---

### 3. ビュー・テンプレート（Blade） — 2026-12-04 ✅ 完了

**やったこと**

- `resources/views/layouts/app.blade.php` に共通レイアウトを作成（`@yield` で差し込み位置を指定）
- `resources/views/components/card.blade.php` にコンポーネントを作成（`$slot` で中身を受け取る）
- `resources/views/articles/index.blade.php`（一覧）と `show.blade.php`（詳細）を `@extends` / `@section` で作成
- `ArticleController` の `index` / `show` を `view()` で Blade を返すよう変更（記事データは配列で固定、存在しない ID は 404）
- `php artisan view:cache` で Blade の構文エラーがないことを確認
- ブラウザで `/articles`、`/articles/1`、`/articles/99`（404）を確認

**Rails との違いメモ**

- Laravel は子ビューで `@extends('layouts.app')` と明示する。Rails はコントローラ名と同名のレイアウト（`layouts/articles.html.erb`）が自動で適用される
- Laravel の `@yield` / `@section` は、Rails の `yield` / `content_for` に相当する
- Laravel の `<x-card>`（`resources/views/components/`）は、Rails のパーシャル（`render layout:` でブロックを渡す形）に相当する。中身は `$slot` で受け取る
- 値の出力は `{{ }}` が自動エスケープ、`{!! !!}` がエスケープなし。Rails では `<%= %>` が自動エスケープ、`raw` がエスケープなし
- Laravel の `route('articles.show', $id)` は、Rails の `article_path(id)` に相当する
- `@foreach` / `@forelse` / `@if` は、Rails の `each` / `if` に相当する

**つまずいた点・注意点**

- Blade の構文エラーは `php artisan view:cache` で事前に検出できる（確認後は `php artisan view:clear` で元に戻す）
- コンポーネントは `resources/views/components/` に置くと `<x-card>` で呼べる。名前付きスロットは `<x-slot:title>`
- `{!! !!}` は信頼できる HTML にだけ使う。ユーザー入力を出すと XSS の原因になる
- 存在しない ID は `abort_if($article === null, 404)` で 404 にする

#### 手を動かす課題：記事一覧・詳細画面を共通レイアウト付きで作る

**1. ディレクトリを作成**

```bash
mkdir -p resources/views/layouts resources/views/components resources/views/articles
```

**2. 共通レイアウト（`resources/views/layouts/app.blade.php`）**

```html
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
```

**3. コンポーネント（`resources/views/components/card.blade.php`）**

```html
<div class="card">
    <h2>{{ $title }}</h2>
    <div>{{ $slot }}</div>
</div>
```

**4. 一覧（`resources/views/articles/index.blade.php`）**

```html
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
```

**5. 詳細（`resources/views/articles/show.blade.php`）**

```html
@extends('layouts.app')

@section('title', $article['title'])

@section('content')
    <x-card>
        <x-slot:title>{{ $article['title'] }}</x-slot:title>

        <p>{!! $article['body'] !!}</p>
        <p>エスケープ表示: {{ $article['body'] }}</p>
    </x-card>

    <p><a href="{{ route('articles.index') }}">一覧へ戻る</a></p>
@endsection
```

**6. コントローラ（`app/Http/Controllers/ArticleController.php`）**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    private function articles(): array
    {
        return [
            ['id' => 1, 'title' => 'Bladeの基本', 'body' => 'レイアウト継承は <strong>@extends</strong> を使う'],
            ['id' => 2, 'title' => 'コンポーネント', 'body' => '<em>x-card</em> とスロットで部品化'],
            ['id' => 3, 'title' => 'ディレクティブ', 'body' => '@foreach と @if で繰り返しと分岐'],
        ];
    }

    public function index()
    {
        return view('articles.index', ['articles' => $this->articles()]);
    }

    public function create()
    {
        return '記事作成フォーム';
    }

    public function store(Request $request)
    {
        return '記事を保存しました';
    }

    public function show(string $id)
    {
        $article = collect($this->articles())->firstWhere('id', (int) $id);

        abort_if($article === null, 404);

        return view('articles.show', ['article' => $article]);
    }

    public function edit(string $id)
    {
        return '記事編集フォーム: ID = ' . $id;
    }

    public function update(Request $request, string $id)
    {
        return '記事を更新しました: ID = ' . $id;
    }

    public function destroy(string $id)
    {
        return '記事を削除しました: ID = ' . $id;
    }
}
```

**7. Blade の構文チェック**

```bash
php artisan view:cache && php artisan view:clear
```

**8. ブラウザで動作確認**

```bash
php artisan serve
```

- `http://127.0.0.1:8000/articles` → 一覧、リンク3件、共通ヘッダー・フッター
- `http://127.0.0.1:8000/articles/1` → 詳細、カード表示。`{!! !!}` は太字、`{{ }}` はタグが文字のまま表示
- `http://127.0.0.1:8000/articles/99` → 404

#### Laravel と Rails の対応表（ビュー）

| 項目 | Laravel（Blade） | Rails（ERB） |
|---|---|---|
| レイアウトの適用 | 子ビューに `@extends('layouts.app')` | コントローラ名と同名のレイアウトが自動適用 |
| 差し込み位置 | `@yield('content')` | `yield` |
| タイトルの差し替え | `@section('title', ...)` | `content_for :title` |
| 値の出力（エスケープあり） | `{{ $x }}` | `<%= x %>` |
| 値の出力（エスケープなし） | `{!! $x !!}` | `<%= raw x %>` |
| 繰り返し | `@foreach` / `@forelse` | `each` |
| 条件分岐 | `@if` | `if` |
| 部品化 | `<x-card>` + `$slot` | パーシャル + `render layout:` |
| ルートヘルパ | `route('articles.show', $id)` | `article_path(id)` |

---

### 4. バリデーションとフォーム — 2026-12-06 ✅ 完了

**やったこと**

- `php artisan make:request StoreArticleRequest` で FormRequest を作成し、`title`（必須・最大100文字）と `body`（必須）のルールを `rules()` に定義
- `authorize()` の初期値が `false` のため `true` に変更（変更を忘れると 403 になる）
- `ArticleController::store()` の引数を `Request` から `StoreArticleRequest` に変更。コントローラにはバリデーションの記述を置かず、FormRequest に任せた
- `ArticleController::create()` で `view('articles.create')` を返すように変更し、`resources/views/articles/create.blade.php` に投稿フォームを作成
- 入力値は `old('title')` / `old('body')` で復元、エラーは `@error` で項目ごとに表示。エラー件数の一覧も `$errors->any()` で表示
- `php artisan lang:publish` で `lang/en` を生成したうえで `lang/ja` を作成し、`.env` と `.env.example` の `APP_LOCALE` / `APP_FALLBACK_LOCALE` を `ja` に変更
- 空送信・title 101文字・正常値の3パターンを確認（結果は下の「手を動かす課題」の手順9）

**Rails との違いメモ**

- 一番大きい違いは、**バリデーションを書く場所**。Rails はモデルに `validates :title, presence: true, length: { maximum: 100 }` と書き、モデル自身が `valid?` / `errors` を持つ。Laravel のモデルにはバリデーション機構がなく、リクエスト（FormRequest）か `$request->validate()` に書く。同じ「入力チェック」でも、Rails はデータの整合性、Laravel はリクエストの検証、という責務の切り方になっている
- **Strong Parameters と `$fillable` は別物**。Rails の `params.require(:article).permit(:title, :body)` は「コントローラで代入を許可する属性を絞る」仕組みで、バリデーションとは独立している。Laravel の同等品はコントローラではなくモデル側の `$fillable` / `$guarded` で、`Article::create($request->validated())` のように一括代入する。つまり Rails は「許可（Strong Parameters）＋検証（モデル）」、Laravel は「検証（FormRequest）＋許可（モデルの `$fillable`）」と、担当するクラスが入れ替わる
- FormRequest の `authorize()` は Rails の Strong Parameters ではなく、Pundit / CanCanCan に近い認可の入り口。`false` を返すと 403 になる
- 検証失敗時の挙動も違う。Rails は `render :new, status: :unprocessable_entity` で同じ画面を描き直す（フォームオブジェクトが値を保持しているので入力値は自動で残る）。Laravel は 302 でフォームへリダイレクトし、セッションに `$errors` と旧入力を持たせる。入力値の復元は自動ではなく、Blade 側で `old()` を呼ぶ必要がある
- エラーの持ち主も違う。Rails は `@article.errors`（モデルインスタンスに紐づく）、Laravel は `$errors`（`ViewErrorBag`。セッション経由で全ビューに共有されるので、モデルとは無関係）
- 日本語化は、Rails が `config/locales/ja.yml` と `config.i18n.default_locale = :ja`、Laravel が `lang/ja/*.php` と `APP_LOCALE=ja`。項目名の置き換えは、Rails の `human_attribute_name` / `activerecord.attributes` に対して、Laravel は `lang/ja/validation.php` の `attributes` 配列

**つまずいた点・注意点**

- `make:request` が生成する `authorize()` は `return false;` になっている。ここを `true` にしないと、ルール以前に 403 で弾かれる
- `APP_LOCALE=ja` にしても `lang/ja/validation.php` が無ければメッセージは英語（`fallback_locale`）のまま。言語ファイルの追加とロケール設定はセットで行う
- `max` のメッセージは `validation.max` ではなく、値の型ごとの `max.array` / `max.file` / `max.numeric` / `max.string` から選ばれる。文字列には `max.string` が使われるので、そこを訳さないと日本語にならない。`max` 配下の4キーとも訳しておくと安全
- `textarea` の `old()` は属性では入らない。`<textarea>{{ old('body') }}</textarea>` のようにタグの中に書く
- 検証失敗時は 302 で戻るだけなので、curl で確認するときは `-L` を付けない。`-L` を付けるとリダイレクト先へ同じ POST を再送しようとして 405 になる。POST の後に GET でフォームを開き直して、`$errors` と `old()` を確認する
- `.env` は Git 管理外なので、`APP_LOCALE` を変えたら `.env.example` も合わせて更新しておく（設定を配布する側の値になる）

#### 手を動かす課題：投稿フォームに FormRequest でバリデーションを入れ、エラー時に入力値を残す

**1. FormRequest を生成**

```bash
php artisan make:request StoreArticleRequest
```

**2. `authorize()` と `rules()` を実装（`app/Http/Requests/StoreArticleRequest.php`）**

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    /**
     * このリクエストを実行する権限があるかを判定する。
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 適用するバリデーションルール。
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string'],
        ];
    }
}
```

**3. 日本語の言語ファイルを作成**

まず英語の言語ファイルを publish する（`lang/en` が作られる）。

```bash
php artisan lang:publish
```

次に `lang/ja` を作り、`lang/en` を元に日本語化する。

```bash
mkdir -p lang/ja
```

`lang/ja/validation.php`（このモジュールで使うキーを抜粋）

```php
<?php

return [

    'max' => [
        'array' => ':attributeは:max個以下でなくてはなりません。',
        'file' => ':attributeは:maxキロバイト以下でなくてはなりません。',
        'numeric' => ':attributeは:max以下でなくてはなりません。',
        'string' => ':attributeは:max文字以下でなくてはなりません。',
    ],

    'required' => ':attributeは必須です。',
    'string' => ':attributeは文字列でなくてはなりません。',

    // :attribute に入れる項目名
    'attributes' => [
        'title' => 'タイトル',
        'body' => '本文',
    ],

];
```

> このリポジトリの `lang/ja/validation.php` は、`lang/en/validation.php` の全キーを同じ順番で日本語にしたもの。上の抜粋だけでもこのモジュールの3パターンは日本語で表示されるが、他のルールを使うとキー名がそのまま出るので、必要になった時点で訳を足していく。

`lang/ja/auth.php` / `passwords.php` / `pagination.php` も同じ要領で作成する（全文はリポジトリを参照）。

**4. ロケールを `ja` に変更（`.env` と `.env.example`）**

```dotenv
APP_LOCALE=ja
APP_FALLBACK_LOCALE=ja
```

**5. コントローラを FormRequest 受け取りに変更（`app/Http/Controllers/ArticleController.php`）**

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // index / show / edit / update / destroy はモジュール3のまま

    public function create()
    {
        return view('articles.create');
    }

    public function store(StoreArticleRequest $request)
    {
        return '記事を保存しました';
    }
}
```

> `use Illuminate\Http\Request;` は `update()` で使っているので残す。`update()` まで FormRequest 化すると、この時点では使わないクラスが増えるので分けている。

**6. 投稿フォーム（`resources/views/articles/create.blade.php`）**

```html
@extends('layouts.app')

@section('title', '記事作成')

@section('content')
    <h1>記事作成</h1>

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

    <form method="POST" action="{{ route('articles.store') }}">
        @csrf

        <div class="field">
            <label for="title">タイトル</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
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
            >{{ old('body') }}</textarea>
            @error('body')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">保存する</button>
    </form>

    <p><a href="{{ route('articles.index') }}">一覧へ戻る</a></p>
@endsection
```

**7. レイアウトにエラー表示用のスタイルを追記（`resources/views/layouts/app.blade.php` の `<style>` 内）**

```css
.field { margin-bottom: 16px; }
.field label { display: block; font-weight: bold; margin-bottom: 4px; }
.field input[type="text"], .field textarea { width: 100%; box-sizing: border-box; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font: inherit; }
.is-invalid { border-color: #d32f2f; }
.error-message { color: #d32f2f; font-size: 0.9rem; margin: 4px 0 0; }
.alert-error { border: 1px solid #d32f2f; background: #fdecea; color: #d32f2f; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; }
.alert-error ul { margin: 8px 0 0; padding-left: 20px; }
```

**8. 構文チェックとキャッシュのクリア**

```bash
php artisan view:cache && php artisan view:clear
php artisan config:clear
```

**9. ブラウザで動作確認**

```bash
php artisan serve
```

- `http://127.0.0.1:8000/articles/create` → フォームが表示される
- 空のまま送信 → 「タイトルは必須です。」「本文は必須です。」
- タイトルに101文字入れて送信 → 「タイトルは100文字以下でなくてはなりません。」が表示され、入力した文字列と本文がフォームに残る
- 正常な値で送信 → 「記事を保存しました」

#### Laravel と Rails の対応表（バリデーション）

| 項目 | Laravel | Rails |
|---|---|---|
| 検証の記述場所 | FormRequest の `rules()` | モデルの `validates` |
| 単発の検証 | `$request->validate([...])` | `validates` / `validate` |
| 必須 | `'required'` | `presence: true` |
| 最大文字数 | `'max:100'` | `length: { maximum: 100 }` |
| 許可する属性の制限 | モデルの `$fillable` / `$guarded` | コントローラの Strong Parameters（`permit`） |
| 認可 | FormRequest の `authorize()` | Pundit / CanCanCan などのポリシー |
| 検証済みデータの取得 | `$request->validated()` | `params.require(...).permit(...)` |
| 検証失敗時 | 302 リダイレクト＋セッションに `$errors` / 旧入力 | `render :new`（モデルの `errors` を保持） |
| エラーの参照 | `$errors->first('title')` / `@error('title')` | `@article.errors[:title]` |
| 入力値の復元 | `old('title')` を明示 | フォームビルダーが自動で復元 |
| 日本語化 | `lang/ja/validation.php` + `APP_LOCALE=ja` | `config/locales/ja.yml` + `config.i18n.default_locale` |

---

## セットアップ手順（モジュール1の詳細記録）

### 1. 前提条件

- WSL2 がインストール済みであること
- Ubuntu（この手順では 22.04 Jammy を想定）がセットアップ済みであること

### 2. mise のインストール（すでにインストール済みのため参考）

```bash
sudo apt update && sudo apt install -y curl git
curl https://mise.run | sh
```

シェル設定ファイルに mise を読み込む設定を追加します。

```bash
echo 'eval "$(~/.local/bin/mise activate bash)"' >> ~/.bashrc
source ~/.bashrc
```

### 3. PHP ビルドに必要な依存パッケージのインストール

```bash
sudo apt update
sudo apt install -y \
  autoconf bison build-essential curl gettext git libgd-dev \
  libcurl4-openssl-dev libedit-dev libicu-dev libjpeg-dev \
  libmysqlclient-dev libonig-dev libpng-dev libpq-dev libreadline-dev \
  libsqlite3-dev libssl-dev libxml2-dev libzip-dev openssl \
  pkg-config re2c zlib1g-dev libwebp-dev
```

### 4. PHP のインストール

```bash
mise use -g php@8.3
```

### 5. Composer のインストール（すでにインストール済みのため参考）

```bash
composer -V
```

### 6. Laravel プロジェクトの作成

```bash
composer create-project laravel/laravel my-app
cd my-app
```

### 7. 開発サーバーの起動

```bash
php artisan serve
```

---

## ライセンス

この README は自由にご利用ください。
