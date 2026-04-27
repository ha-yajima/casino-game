<?php
session_start();
require('dbconnect.php');
if (!isset($_SESSION['id'])) { header('Location: login.php'); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $db->prepare('UPDATE members SET point = point + 500 WHERE id = ?');
    $stmt->execute(array($_SESSION['id']));
    echo '<script>location.href="index.php";</script>';
    exit();
}
$member = $db->prepare('SELECT point FROM members WHERE id=?');
$member->execute(array($_SESSION['id']));
$m = $member->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カジノ| ポイントチャージ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        
   <h1>ポイントチャージ</h1>
<p>現在の所持：<?php echo number_format($m['point']); ?> pt</p>
<form method="post"><input type="submit" value="500ptチャージ"></form>
<a class="back" href="index.php">戻る</a> 
</div>
</body>
</html>
