<?php
session_start();
require_once 'dbconnect.php'; // データベース接続

// 1. 最新の履歴20件を取得（名前を出すためにmembersテーブルと結合）
$sql = "SELECT h.*, m.name 
        FROM game_history h 
        JOIN members m ON h.member_id = m.id 
        ORDER BY h.created_at DESC 
        LIMIT 15";
$stmt = $db->query($sql);
$activities = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カジノ | Timeline</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>LIVE ACTIVITY</h1>
        
        <div class="activity-list">
            <?php foreach ($activities as $act): ?>
                <div class="activity-item">
                    <span class="time"><?= date('H:i', strtotime($act['created_at'])) ?></span>
                    <span class="name"><strong><?= htmlspecialchars($act['name'], ENT_QUOTES) ?></strong>さん</span>
                    <span class="game"><?= htmlspecialchars($act['game_name'], ENT_QUOTES) ?></span>
                    
                    <?php if ($act['change_amount'] > 0): ?>
                        <span class="amount profit-plus">+<?= number_format($act['change_amount']) ?> pt</span>
                    <?php else: ?>
                        <span class="amount profit-minus"><?= number_format($act['change_amount']) ?> pt</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="index.php" class="back">ロビーに戻る</a>
    </div>
</body>
</html>