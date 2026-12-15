# Laravel Lesson レビュー②

## Todo編集機能

### @method('PUT')を記述した行に何が出力されているか
<input type="hidden" name="_method" value="PUT">

### findメソッドの引数に指定しているIDは何のIDか
クエリパラメーター

### findメソッドで実行しているSQLは何か
SELECT * FROM todos WHERE id = $id;

### findメソッドで取得できる値は何か
指定したIDと一致するtodoオブジェクト（指定したIDのレコード）

### saveメソッドは何を基準にINSERTとUPDATEを切り替えているのか
指定したオブジェクトがデータベースに登録されているか

## Todo論理削除

### traitとclassの違いとは
traitは、インスタンスができず、classにプロパティやメソッドを追加し、複数のclass間で共通化できるもの
classの場合は、継承すると継承元のプロパティやメソッドが使用可能になるもの

### traitを使用するメリットとは
traitは、共通のコードを何度も書かなくてよいため、管理しやすいこと

## その他

### TodoControllerクラスのコンストラクタはどのタイミングで実行されるか
インスタンス化した時

### RequestクラスからFormRequestクラスに変更した理由
Requestクラスは、フォームから送信されたデータを受け取るためのクラス。
FormRequestクラスは、データの受け取りに加えて、バリデーションもまとめて行うクラス。
今回は、入力値が空（NULL）の場合と256文字以上の入力を制限するため。

### $errorsのhasメソッドの引数・返り値は何か
引数は'content'、返り値はbool値

### $errorsのfirstメソッドの引数・返り値は何か
引数は'content'、最初に発生したエラーメッセージを取得

### フレームワークとは何か
指定の操作をすることでアプリケーションができるように、必要な機能や仕組みが、あらかじめ用意されている枠組みのこと

### MVCはどういったアーキテクチャか
Model、View、Controllerに分ける設計構造

### ORMとは何か、またLaravelが使用しているORMは何か
データベースのテーブルをオブジェクトを通じて操作できるようにすること
Eloquent ORM

### composer.json, composer.lockとは何か
composer.jsonは、プロジェクトで必要なパッケージや、そのバージョンの条件を記述するファイル
composer.lockは、実際にインストールされたパッケージの正確なバージョンを記録するファイル

### composerでインストールしたパッケージ（ライブラリ）はどのディレクトリに格納されるのか
vendorディレクトリ