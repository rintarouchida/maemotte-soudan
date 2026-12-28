# task03: 静的解析・テスト・CIの整備

- 対応する段階: requirements.md 13章「順番1」(3/3)
- 前提タスク: task02
- 参照: requirements.md 10章、12.2

## ゴール

品質チェックがローカルで一通り実行でき、同じ内容をGitHub Actionsでも動かせる状態にする。

## やること

### 1. ローカルのチェック
- [x] Pint: `pint.json` は `laravel` プリセットを使う
- [x] Larastan: 対象は `app`、`config`、`database`、`routes`。レベルは7(portfolio02と同じ)
- [x] PHPUnit: `phpunit.xml` のDBを、SQLiteからMySQLの `testing` に変更する
- [x] テスト中にメールが外へ送られない設定(`MAIL_MAILER=array`)になっていることを確認する
- [x] svelte-check: エラー0件にする
- [x] 上記とフロントのビルドをまとめて実行する、Composerスクリプトを1つ用意する(例: `composer ci:check`)

### 2. GitHub Actions
- [x] キット付属のワークフローを、`.github/workflows/ci.yml` に置き換える
- [x] 実行条件は、プルリクエストと `main` へのpush
- [x] 実行内容は、Pint → Larastan → PHPUnit(MySQL 8.4のサービスコンテナ) → svelte-check → 本番ビルド
- [x] Wayfinder(ルートの型定義)の生成を、svelte-checkとビルドの前に実行する

## 完了条件

- [x] まとめて実行するコマンドがローカルで成功する
- [x] わざとテストを1つ失敗させると、コマンドも失敗する(確認後に戻す)

## 補足

GitHubリポジトリを先に用意したため、GitHub上でのCI成功の確認もこのタスクで行う(当初はtask11の予定だった)。
