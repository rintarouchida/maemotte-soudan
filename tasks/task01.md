# task01: 開発環境の構築

- 対応する段階: requirements.md 13章「順番1」(1/3)
- 前提タスク: なし
- 参照: requirements.md 10章、11章

## ゴール

Docker上でLaravel + Svelteのスターターキットが起動し、ブラウザで画面が表示される。

## 前提となる環境

- このMacにはPHP・Composer・Node.jsが入っていない。コマンドはすべてDocker(Laravel Sail)の中で実行する
- portfolio01 / portfolio02 のコンテナは停止した(データは残している)。後で同時に起動しても衝突しないよう、次の専用ポートを使う

| 用途 | portfolio01 / 02が使用 | このアプリ |
|---|---|---|
| アプリ | 80 / 8080 | **8081** |
| Vite | 5173 / 5174 | **5175** |
| MySQL | 3306 / 3307 | **3308** |
| Mailpit(SMTP) | 1025 | **1026** |
| Mailpit(画面) | 8025 | **8026** |

## やること

### 1. プロジェクトの作成
- [x] `laravel/svelte-starter-kit` を、Composerのコンテナを使って一時フォルダに作成する
- [x] 既存の `requirements.md`、`docs/`、`tasks/` を残したまま、プロジェクト直下へ移す(`.env.example` などのドットファイルも忘れない)
- [x] `git init` し、`.gitignore` に `.env`、`vendor`、`node_modules`、`public/build`、`.DS_Store` が含まれることを確認する

### 2. Docker(Sail)
- [x] `compose.yaml` に `laravel.test`(PHP 8.3)、`mysql`(8.4)、`mailpit` を定義する
- [x] ポートは上の表のとおりとし、`127.0.0.1` だけに公開する
- [x] MySQLにテスト用DB `testing` も作られるようにする
- [x] Viteの開発サーバーが、コンテナの外(5175)から見えるようにする

### 3. 環境設定
- [x] `.env.example` と `.env` を設定する
  - `APP_NAME="まえもって相談"`、`APP_URL=http://localhost:8081`
  - `APP_LOCALE=ja`、`APP_FAKER_LOCALE=ja_JP`
  - `DB_CONNECTION=mysql`、`DB_HOST=mysql`
  - `SESSION_DRIVER=file`、`CACHE_STORE=file`、`QUEUE_CONNECTION=sync`(常駐プロセスを使わないため)
  - `SESSION_COOKIE` はこのアプリ専用の名前にする(portfolio02と同じ `localhost` なので、Cookieの衝突を防ぐ)
  - `MAIL_MAILER=smtp`、`MAIL_HOST=mailpit`、`MAIL_PORT=1025`(コンテナ間の通信なので1025のまま)
- [x] `config/app.php` のタイムゾーンを `Asia/Tokyo` にする(R7)
- [x] 入力エラーなどの日本語メッセージを `lang/ja` に用意する

## 完了条件

- [x] `./vendor/bin/sail up -d` で3つのコンテナが起動する
- [x] `sail artisan migrate` が成功する
- [x] `sail npm run dev` と `sail npm run build` のどちらでも、http://localhost:8081 に画面が表示される
- [x] http://localhost:8026 でMailpitの画面が開く
- [x] portfolio01 / 02 のコンテナが停止しており、データ(ボリューム)が残っている
