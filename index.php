<?php
session_start();
require('dbconnect.php');

// ログインしていなければ会員登録へ
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

// 1. SQLでログインユーザーの情報を取得
$members = $db->prepare('SELECT name, point FROM members WHERE id=?');
$members->execute(array($_SESSION['id']));
$member = $members->fetch();

// 万が一、DBにデータがなかった時の処理
if (!$member) {
    header('Location: customer.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>カジノ | ロビー</title>
</head>
    

<div class="container">
    <header class="lobby-header">
        <h1>CASINO LOBBY</h1>
        <div class="user-info">
            <p>ようこそ、<strong><?= htmlspecialchars($member['name'], ENT_QUOTES) ?></strong> 様</p>
            <div class="balance-card">
                <span>所持ポイント:</span>
                <span class="amount"><?= number_format($member['point']) ?> pt</span>
            </div>
        </div>
    </header>
<body>
    <div class="menu-grid">
        <a href="blackjack.php?reset=1" class="menu-item">
            <span class="icon">♠️</span>
            <span class="label">Blackjack</span>
        </a>
        <a href="ranking.php" class="menu-item">
            <span class="icon">🏆</span>
            <span class="label">Ranking</span>
        </a>
        <a href="activity.php" class="menu-item">
            <span class="icon">⏱</span>
            <span class="label">Timeline</span>
        </a>
        <a href="kakin.php" class="menu-item">
            <span class="icon">💰</span>
            <span class="label">Charge</span>
        </a>
    </div>

    <footer class="lobby-footer">
        <a href="logout.php" class="btn-secondary">ログアウト</a>
        <a href="withdrawal.php" class="btn-danger">退会</a>
    </footer>
</div>
</body>
</html>