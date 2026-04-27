<?php
session_start();

// セッション情報を削除
$_SESSION = array();

// セッションを破棄
session_destroy();

// ログイン（会員登録）画面へ遷移
header('Location: login.php');
exit();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カジノ| ログアウト</title>
</head>
<body>

</body>
</html>