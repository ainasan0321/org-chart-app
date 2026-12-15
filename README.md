# 組織図管理アプリ

社員の所属・役職を**履歴として管理**し、会社の組織図を表示するWebアプリです。

## 開発者
中村 蒼奈

## デモ：
- **公開URL**: https://org-chart-app-1hgw.onrender.com
- **ログイン画面URL**: https://org-chart-app-1hgw.onrender.com/login
※無料プランのため、初回アクセスは起動に、1分ほどかかります。データは再起動時に初期状態へ戻ります。

| 権限 | メールアドレス | パスワード |
|---|---|---|
| 人事部（すべての操作） | hr@example.com | password |
| 一般社員（閲覧と本人情報の編集） | staff@example.com | password |

## 制作背景
現職では社員一覧がなく、各支店の退職予定者・産休などによる人事関連を把握しづらい状況でした。社員を探すには、更新されていない古いPDFの組織図を1つずつ開いて名前を検索する必要があり、見つからなければ別のPDFを探し回っていました。
この手間をなくし、誰がどこに所属し、今どのような状況かを一か所で確認できるようにしたいと考え、このアプリを作成しました。

## 画面・動画
- 部署一覧
<img width="1433" height="898" alt="スクリーンショット 2026-12-15 7 27 36" src="https://github.com/user-attachments/assets/f2ff3ba9-604e-4520-b604-a32b9889513e" />
<img width="1031" height="910" alt="スクリーンショット 2026-12-15 7 28 17" src="https://github.com/user-attachments/assets/3fe4a820-b656-4b76-bd60-1209cc8c5a80" />


- 人事部の社員一覧
<img width="1457" height="904" alt="スクリーンショット 2026-12-14 22 55 43" src="https://github.com/user-attachments/assets/d48ccd88-f355-4797-9cb6-bad442987fb5" />

- 一般ユーザーの権限付社員一覧
<img width="1458" height="728" alt="スクリーンショット 2026-12-15 7 21 09" src="https://github.com/user-attachments/assets/c6b90f79-cd58-4c14-9932-f07fdcf7dee5" />


## 使用技術
- Docker/Docker Compose(Laravel sail)
- PHP:8.5.8/ Laravel:10.50.5/ MySQL/8.4.10

## 主な機能
**認証機能（Laravel Fortify / Policy）**
- ログイン・ログアウト・ログイン状態保持
- 人事部（HR）による新規社員・ログインアカウントの発行と全体管理
- 一般社員による自己プロフィール（氏名・メールアドレス）の限定編集
**社員一覧・複合検索**
- 氏名（部分一致）、部署（`<datalist>` による候補絞り込み・部分一致）、役職、在籍ステータスでの複合検索
- ステータス別の色分けバッジ表示（在籍 / 退職予定 / 休職中 / 産休中 / 退職済）
- 検索条件を引き継いだCSVダウンロード
**組織図（階層ツリー表示）**
- 自己参照リレーションによる本社 ＞ 本部・支店 ＞ 課の階層構造表示
- 全体組織図のCSV出力および部署単位のCSV出力
**所属・役職の履歴管理**
- 異動や昇進の履歴（開始日・終了日・変更理由）の蓄積と兼務への対応
**帳票風CSV出力**
- ExcelやNumbersで文字化けしないBOM付きUTF-8形式
- 1行目に帳票タイトル（社員一覧 / 部署名 / 組織図）と出力日時を自動記載

## 設計で工夫した点
### 1. 認証（`users`）と人事データ（`employees`）のテーブル分離
ログイン権限と人事データのライフサイクルが異なるため、テーブルを分離しました。
- **退職者や未ログイン役員への対応**：退職者は即座にログインを停止しつつ、人事データとしては「退職済」の状態で過去の組織図に残せます。また、システムにログインしない役員等も管理できるよう、`user_id` を任意項目（nullable）としました。

### 2. 中間テーブル（履歴テーブル）の独立による過去追跡と兼務対応
部署の履歴（`department_histories`）と役職の履歴（`employee_position`）を独立させ、それぞれに開始日・終了日を持たせました。
- **履歴の蓄積**：異動や昇進時にデータを上書きせず履歴として積み上げることで、過去の経歴追跡を可能にしました。
- **兼務への対応**：複数の部署や役職を同時に兼務している社員（終了日が `null` のレコードが複数ある状態）も自然に表現できます。

### 3. 自己参照リレーションによる柔軟な組織階層（`departments`）
部署マスタに自身のIDを参照する `parent_id` を持たせることで、固定的な「部・課」の2階層にとどまらず、本社 ＞ 本部・支店 ＞ 課といった多階層の組織構造や組織改編に柔軟に対応できる設計にしました。

### 4. 主キーへの ULID 採用と Enum による型安全な状態管理
- **ULID の採用**：従業員情報を扱うため、URLのID連番から他の社員データや総社員数を推測されるリスクを防ぐセキュリティ面と、タイムスタンプを含むためインデックス効率が落ちにくい検索パフォーマンス面を両立しました。
- **Enum の活用**：在籍・退職予定・休職中・産休中・退職済といった5つのステータスを PHP の `Enum` で管理し、文字列の打ち間違い防止とバッジ表示色の集約を行いました。

### 5. 実務を想定したロール別権限管理（Policy）とパフォーマンス意識
- **権限の切り分け**：新規アカウント発行や他社員の異動・昇進登録は人事部（`HR`）のみに制限し、一般社員は自身のプロフィール（氏名・メールアドレス）のみ編集できるよう `Policy` で制御しました。
- **N+1問題の解消**：組織図の階層描画やCSV出力において、一括読み込み（Eager Loading）とメモリ上でグループ化する設計を採り、クエリ発行数を最小限に抑えました。


## ローカルでの起動方法
Docker が必要です。

## 環境構築手順（ローカル起動方法）
```bash
# 1. リポジトリのクローン
git clone https://github.com/ainasan0321/org-chart-app.git
cd org-chart-app

# 2. 環境変数ファイルの作成
cp .env.example .env

# 3. Composerパッケージのインストール（Docker経由）
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php82-composer:latest \
    composer install --ignore-platform-reqs

# 4. Laravel Sail コンテナの起動
./vendor/bin/sail up -d

# 5. アプリケーションキーの生成
./vendor/bin/sail artisan key:generate

# 6. マイグレーションとデモデータの投入
./vendor/bin/sail artisan migrate:fresh --seed

# 7. フロントエンドのビルド
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```
起動後、ブラウザで `http://localhost/login` にアクセスしてください。

## テストの実行
Featureテストを実装し、テストカバレッジ **60.3%** を達成しています。

```bash
./vendor/bin/sail artisan test
./vendor/bin/sail artisan test --coverage --min=60
```
