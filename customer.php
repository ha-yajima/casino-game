<?php
session_start();
require('dbconnect.php');
$error = [];

if(!empty($_POST)) {
    // エラー項目の確認
    if ($_POST['name'] == '') {
        $error['name'] = 'blank';
    }
    if (strlen($_POST['password']) < 4) {
        $error['password'] = 'length';
    }
    if ($_POST['password'] == '') {
        $error['password'] = 'blank';
    }

    // 重複アカウントのチェック
    if (empty($error)) {
        $member = $db->prepare('SELECT COUNT(*) AS cnt FROM members WHERE name=?');
        $member->execute(array($_POST['name']));
        $record = $member->fetch();
        if ($record['cnt'] > 0) {
            $error['name'] = 'duplicate';
        }
    }

    if (empty($error)) {
        // 1. 登録処理
        $statement = $db->prepare('INSERT INTO members (name, password, point, created_at) VALUES (?, ?, ?, NOW())');
        $statement->execute(array(
            $_POST['name'],
            password_hash($_POST['password'], PASSWORD_DEFAULT), // ハッシュ化
            1000 // 初期ポイント
        ));

        // 2. ID取得 & 3. ログイン状態
        $_SESSION['id'] = $db->lastInsertId();
        $_SESSION['time'] = time();

        header('Location:index.php'); 
        exit();
    }
}?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カジノ| 会員登録</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body class="lobby-mode">
<main class="registration">
    <div class="container">
    <h1>会員登録</h1>
<p>次のフォームに必要事項をご記入ください。</p>
<form action="" method="post" enctype="multipart/form-data">
    <dl>
        <dt>ID</dt>
        <dd>
            <input type="text" name=name size="35" maxlength="255" value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES); ?>" />
            <?php if (!empty($error['name']) && $error['name'] === 'blank'): ?>
            <p class="error">*IDを入力してください</p>
            <?php endif ?> 
        </dd>
        <dt>パスワード</dt>
        <dd>
            <input type="password" name="password" size="10" maxlength="20" value="" />
            <?php if (!empty($error['password']) && $error['password'] === 'blank'): ?>
            <p class="error">* パスワードを入力してください</p>
            <?php endif ?>
            <?php if (!empty($error['password']) && $error['password'] === 'length'): ?>
            <p class="error">* パスワードは4文字以上入力してください</p>
            <?php endif ?>
        </dd>
    </dl>
    <div><input type="submit" value="登録する">
    <a class="back" href="index.php">ロビーに戻る</a>
</div>
</div>
    
    
</form>
    
</main>

</body>
</html>