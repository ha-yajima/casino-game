<?php
session_start();
require('dbconnect.php');
if (!isset($_SESSION['id'])) { header('Location: login.php'); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 物理削除を実行
    $id = $_SESSION['id'];
    $db->prepare('DELETE FROM members WHERE id=?')->execute([$id]);

    // セッションを完全にクリアしてログイン画面へ
    $_SESSION = array();
    session_destroy();
    echo '<script>alert("退会が完了しました。ご利用ありがとうございました。"); location.href="customer.php";</script>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    
    <meta charset="UTF-8">
    <title>カジノ| 退会確認</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="lobby-mode">
<div class="container">
    <h1>退会確認</h1>
    <p class="withdrawal" >本当に退会しますか？<br>この操作は取り消せません（全データが削除されます）。</p>
    <form method="post">
        <input type="submit" value="同意して完全に退会する" style="background: #c62828; color: white;">
    </form>
    <a class="back" href="index.php">ロビーに戻る</a>
</div>
</body>
</html>