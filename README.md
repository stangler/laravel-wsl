# Laravel 学習リポジトリ（WSL環境）

Laravel 学び直し用のリポジトリです。WSL 上の環境構築手順と、学習ダッシュボードで進めた内容のメモをここに残します。あとから見直して復習するめの記録です。

- 学習の進め方：ダッシュボードのモジュール順に、1日1時間ペースを目安
- 進捗サマリ：**2 / 14 モジュール完了**（フェーズ1 進行中）

---

## 学習メモ

モジュールごとに「やったこと」「Rails との違い」「つまずいた点」を残します。新しいモジュールが終わるたびに、上に追記していきます。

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
// 最初の1を取得して配列で確認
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
