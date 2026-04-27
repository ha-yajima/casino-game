<?php
session_start();
require('dbconnect.php');

$ranks = $db->query('SELECT name, total_profit FROM members ORDER BY total_profit DESC LIMIT 10;');

// 2. 自分の順位を計算（自分より収支が高い人の数 + 1）
$my_rank_stmt = $db->prepare('SELECT COUNT(*) + 1 AS rank FROM members WHERE total_profit > (SELECT total_profit FROM members WHERE id = ?)');
$my_rank_stmt->execute([$_SESSION['id']]);
$my_rank = $my_rank_stmt->fetch();

// 自分の現在の収支も取得しておくと親切です
$my_info_stmt = $db->prepare('SELECT total_profit FROM members WHERE id = ?');
$my_info_stmt->execute([$_SESSION['id']]);
$my_info = $my_info_stmt->fetch();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カジノ | ランキング</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
<div class="container">
    <h1>ランキング (TOP 10)</h1>
    ※所持金ではなく、ゲームで稼いだ「獲得金額」での順位です。<br>
    ※チャージした金額は入りません。


<table border="1">
    <tr><th>順位</th><th>名前</th><th>収支</th></tr>
    <?php $i = 1; while($row = $ranks->fetch()):
        $profit_class = ($row['total_profit'] >= 0) ? 'profit-plus' : 'profit-minus';
        $profit_display = ($row['total_profit'] >= 0) ? '+' . number_format($row['total_profit']) : number_format($row['total_profit']);
    ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo htmlspecialchars($row['name'], ENT_QUOTES); ?></td>
        <td class="<?php echo $profit_class; ?>">
            <?php echo $profit_display; ?> pt
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<div class="my-rank-box">
    <p>あなたの現在の順位: <strong><?= $my_rank['rank'] ?> 位</strong></p>
    <p>通算収支: <span><?= number_format($my_info['total_profit']) ?> pt</span></p>
    
    <?php if ($my_rank['rank'] > 10): ?>
        <p class="rank-advice">あと少しでTOP10入りです！頑張りましょう！</p>
    <?php else: ?>
        <p class="rank-advice">見事TOP10入りしています！この調子です！</p>
    <?php endif; ?>
</div>
<a class="back" href="index.php">ロビーに戻る</a>
</div>

</body>
</html>