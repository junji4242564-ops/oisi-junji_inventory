# 在庫管理システム

商品の在庫を管理する Web アプリケーションです。
入庫・出庫を登録すると在庫数が自動で増減し、履歴が残ります。
在庫数が発注点以下になった商品は「在庫アラート」としてダッシュボードに表示されます。

## 使用技術

- Laravel 13
- PHP 8.5
- MySQL 8.4
- Laravel Sail（Docker）
- Laravel UI（Bootstrap 5）

## 環境構築の手順

前提：Docker Desktop と WSL2（Ubuntu）がインストールされていること。
以下のコマンドは、すべて Ubuntu のターミナルで実行します。

```bash
# 1. リポジトリをクローン
git clone https://github.com/junji4242564-ops/oisi-junji_inventory.git
cd oisi-junji_inventory

# 2. .env を作成
cp .env.example .env

# 3. Composer のパッケージをインストール（Sail を使う前なので Docker で実行）
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs

# 4. コンテナを起動
./vendor/bin/sail up -d

# 5. アプリケーションキーを作成
./vendor/bin/sail artisan key:generate

# 6. テーブルの作成と初期データの登録
./vendor/bin/sail artisan migrate --seed

# 7. 商品画像を表示できるようにする
./vendor/bin/sail artisan storage:link

# 8. CSS・JavaScript をビルド
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

起動後、ブラウザで次の URL を開きます。

| 画面 | URL |
|---|---|
| アプリケーション | http://localhost |
| phpMyAdmin | http://localhost:8080（ユーザー名：sail／パスワード：password） |

## テスト用アカウント

| 名前 | メールアドレス | パスワード |
|---|---|---|
| 山田太郎 | yamada@example.com | password |
| 佐藤花子 | sato@example.com | password |

## 実装した機能

仕様書の機能はすべて実装しました。

| 機能 | 内容 |
|---|---|
| ログイン・ユーザー登録 | Laravel UI を使用。ログインしていないと各画面に入れない |
| ダッシュボード | 在庫アラート（API から fetch で取得、「最新の情報に更新」ボタン付き）、最近の入出庫 5 件 |
| 商品管理 | 一覧（10 件ずつ・在庫アラート行の強調）、詳細（入出庫の最新 10 件）、登録、編集（商品コードは変更不可）、削除 |
| 商品の検索 | 商品名（部分一致）・カテゴリ・仕入先・在庫が少ない商品のみ。組み合わせ可、ページ移動後も条件を保持 |
| 商品画像 | jpg・jpeg・png（2MB まで）。編集で置き換えると古い画像を削除、商品削除時も画像を削除 |
| 入出庫登録 | 入庫・出庫で在庫数を増減。在庫を超える出庫は不可 |
| 入出庫履歴 | 新しい順・20 件ずつ。編集・削除はできない |
| カテゴリ・仕入先管理 | 一覧（商品数を表示）、登録、編集、削除（商品が紐づいている場合は削除不可） |
| 在庫一覧 API | `GET /api/items`。`low_stock=1` で在庫アラートの商品のみ、在庫数の少ない順 |

### 業務ルールの対応

- 在庫数は登録・編集画面では変更できず、入出庫でのみ増減する（R01〜R03）
- 在庫数より多い出庫はエラーにする（R04）
- 入出庫の担当者はログイン中のユーザーを記録する（R05）
- 在庫数の更新と履歴の登録はトランザクションでまとめ、商品の行をロックして同時出庫でも在庫がマイナスにならないようにした（R10・R11）
- 処理は `app/Services/StockMovementService.php` にまとめた

## 工夫したところ・苦労したところ
### 1. 初期データの在庫数と入出庫履歴を一致させた
Seeder で商品の在庫数を直接決めると、「入庫の合計 − 出庫の合計 ＝ 在庫数」が合わなくなるおそれがありました。
そこで、商品は在庫 0 で登録し、入出庫履歴を作ったあとに、履歴の合計から在庫数を計算して保存するようにしました。

### 2. エラー文から原因を探して直した
開発中に、`use` の書き忘れ、ビューファイルの作り忘れ、閉じカッコの漏れなどでエラーが何度も出ました。
エラー文に出ているファイル名と行番号を見て、その場所を確認することで、原因を見つけて直せるようになりました。
特に `Class "Database\Seeders\User" not found` のように、クラス名の前に今いる場所の名前空間が付いているときは、`use` を書き忘れていると気づけるようになりました。

### 3. 開発環境の構築でつまずいたところを、一つずつ確認しながら解決した
最初は PowerShell でコマンドを実行していたため、`curl` が Linux のコマンドとして動かず、プロジェクトを作れませんでした。Ubuntu（WSL）のターミナルで実行することで解決しました。
また、課題説明書のコマンドの `phpmyadmin` が laravel.build で指定できなくなっていたため、MySQL だけでプロジェクトを作成し、`compose.yaml` に phpMyAdmin のサービスを自分で追加しました。
インストールされた Laravel が指定の 11 ではなく 13 だったため、作業を進める前にコーチに確認し、13 で進めてよいと回答をもらってから開発を始めました。