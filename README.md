# WSL + mise + PHP + Laravel セットアップ手順

このドキュメントは、WSL（Ubuntu）上に `mise` を使って PHP と Composer をインストールし、Laravel プロジェクトを作成するまでの手順をまとめたものです。

---

## 1. 前提条件

- WSL2 がインストール済みであること
- Ubuntu（この手順では 22.04 Jammy を想定）がセットアップ済みであること

---

## 2. mise のインストール

```bash
sudo apt update && sudo apt install -y curl git
curl https://mise.run | sh
```

シェル設定ファイルに mise を読み込む設定を追加します。

```bash
echo 'eval "$(~/.local/bin/mise activate bash)"' >> ~/.bashrc
source ~/.bashrc
```

---

## 3. PHP ビルドに必要な依存パッケージのインストール

mise で PHP をソースからビルドするために必要なライブラリをインストールします。

```bash
sudo apt update
sudo apt install -y \
  autoconf bison build-essential curl gettext git libgd-dev \
  libcurl4-openssl-dev libedit-dev libicu-dev libjpeg-dev \
  libmysqlclient-dev libonig-dev libpng-dev libpq-dev libreadline-dev \
  libsqlite3-dev libssl-dev libxml2-dev libzip-dev openssl \
  pkg-config re2c zlib1g-dev libwebp-dev
```

> **注意:** `apt update` を忘れると、パッケージが 404 Not Found で取得できないことがあります。

---

## 4. PHP のインストール

```bash
mise use -g php@8.3
```

バージョン確認:

```bash
php -v
```

---

## 5. Composer のインストール

PHP と一緒に Composer もインストールされている場合があります。以下で確認してください。

```bash
composer -V
```

もしインストールされていない場合は、以下の方法で mise にプラグインを追加してインストールできます。

```bash
mise plugin install composer https://github.com/rajibahmed/asdf-composer.git
mise use -g composer
```

---

## 6. Laravel プロジェクトの作成

### 方法 A: Composer create-project を使う場合（推奨）

```bash
composer create-project laravel/laravel my-app
cd my-app
```

### 方法 B: Laravel Installer を使う場合

```bash
composer global require laravel/installer
```

パスを通すため、`.bashrc` に以下を追加します。

```bash
echo 'export PATH="$HOME/.config/composer/vendor/bin:$PATH"' >> ~/.bashrc
source ~/.bashrc
```

プロジェクト作成:

```bash
laravel new my-app
cd my-app
```

---

## 7. 開発サーバーの起動

```bash
php artisan serve
```

ブラウザで `http://localhost:8000` にアクセスすると、Laravel のウェルカムページが表示されます。

---

## 8. プロジェクトの削除

必要に応じてプロジェクトディレクトリを丸ごと削除できます。

```bash
rm -rf my-app
```

---

## 9. トラブルシューティング

### apt で 404 Not Found が出る

パッケージリストが古くなっている可能性があります。以下を実行してください。

```bash
sudo apt update
```

### Laravel で SQLite 関連のエラーが出る

以下をインストールしてください。

```bash
sudo apt install sqlite3
```

### PHP 拡張が不足している

Laravel に必要な主要な拡張`mbstring`, `openssl`, `pdo`, `xml`, `curl`, `zip` など）は、依存ライブラリを入れておけばビルド時に有効になります。確認する場合は以下を実行してください。

```bash
php -m
```

---

## 10. 参考リンク

- [mise 公式ドキュメント](https://mise.jdx.dev/)
- [Laravel 公式ドキュメント](https://laravel.com/docs)
- [Composer 公式ドキュメント](https://getcomposer.org/doc/)

---

## ライセンス

この README は自由にご利用ください。
