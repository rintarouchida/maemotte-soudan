# task03: 静的解析・テスト・CIの整備

- 対応する段階: requirements.md 13章「順番1」(3/3)
- 前提タスク: task02
- 参照: requirements.md 10章、12.2

## ゴール

品質チェックがローカルで一通り実行でき、同じ内容をGitHub Actionsでも動かせる状態にする。

## やること

### 1. ローカルのチェック
- [ ] Pint: `pint.json` は `laravel` プリセットを使う
- [ ] Larastan: 対象は `app`、`config`、`database`、`routes`。レベルは7(portfolio02と同じ)
- [ ] PHPUnit: `phpunit.xml` のDBを、SQLiteからMySQLの `testing` に変更する
- [ ] テスト中にメールが外へ送られない設定(`MAIL_MAILER=array`)になっていることを確認する
- [ ] svelte-check: エラー0件にする
- [ ] 上記とフロントのビルドをまとめて実行する、Composerスクリプトを1つ用意する(例: `composer ci:check`)

### 2. GitHub Actions
- [ ] キット付属のワークフローを、`.github/workflows/ci.yml` に置き換える
- [ ] 実行条件は、プルリクエストと `main` へのpush
- [ ] 実行内容は、Pint → Larastan → PHPUnit(MySQL 8.4のサービスコンテナ) → svelte-check → 本番ビルド
- [ ] Wayfinder(ルートの型定義)の生成を、svelte-checkとビルドの前に実行する

## 完了条件

- [ ] まとめて実行するコマンドがローカルで成功する
- [ ] わざとテストを1つ失敗させると、コマンドも失敗する(確認後に戻す)

## 補足

GitHubへのpushと、GitHub上でのCI成功の確認は、リポジトリの用意が必要なためtask11で扱う。ローカルでの動作確認には影響しない。
