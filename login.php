<?php
session_start();
require('dbconnect.php');

$error = [];

// 1. 【表示用】データの整理
if (empty($_POST)) {
    $name = $_COOKIE['name'] ?? '';
    $password = $_COOKIE['password'] ?? '';
    $save = (isset($_COOKIE['name']) && $_COOKIE['name'] != '') ? 'on' : '';
} else {
    $name = $_POST['name'] ?? '';
    $password = $_POST['password'] ?? '';
    $save = $_POST['save'] ?? '';
}

// 2. ログイン処理
if (!empty($_POST)) {
    if ($name != '' && $password != '') {
        // 名前でユーザーを検索
        $login = $db->prepare('SELECT * FROM members WHERE name=?');
        $login->execute(array($name));
        $member = $login->fetch();

        // パスワードの照合
        if ($member && password_verify($password, $member['password'])) {
            // ログイン成功
            $_SESSION['id'] = $member['id'];
            $_SESSION['time'] = time();

            // クッキーの保存設定
            if ($save == 'on') {
                setcookie('name', $name, time() + 60 * 60 * 24 * 14);
                setcookie('password', $password, time() + 60 * 60 * 24 * 14);
            } else {
                setcookie('name', '', time() - 3600);
                setcookie('password', '', time() - 3600);
            }

            header('Location: index.php');
            exit();
        } else {
            // 認証失敗
            $error['login'] = 'failed';
        }
    } else {
        // 未入力
        $error['login'] = 'blank';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カジノ| ログイン</title>
</head>

<link rel="stylesheet" href="css/style.css">

<body class="lobby-mode">
    
    <main class="registration">
    <div class="container">
    <div id="lead">
        <p>会員登録がまだの方はこちらから</p>
        <p>&raquo; <a href="customer.php">新規会員登録する</a></p>
        
        <p>名前とパスワードを記入してログインしてください。</p>
        
    </div>
    <form action="" method="post">
        <dl>
            <dt>ID</dt>
            <dd>
                <input type="text" name="name" size="35" maxlength="255"
                value="<?php echo htmlspecialchars($name, ENT_QUOTES); ?>" />
                <?php if (isset($error['login']) && $error['login'] == 'blank'): ?>
                <p class="error">* IDとパスワードをご記入ください。</p>
                    <?php endif; ?>

                <?php if (isset($error['login']) && $error['login'] == 'failed'): ?>
                <p class="error">ログインに失敗しました。正しくご記入ください。</p>
                <?php endif; ?>
            </dd>
            <dt>パスワード</dt>
            <dd>
                <input type="password" name="password" size="35" maxlength="255"
                value="<?php echo htmlspecialchars($_POST['password'] ?? '',ENT_QUOTES); ?>" />
            </dd>
            <dt>ログイン情報の記録</dt>
            <dd>
                <input id="save" type="checkbox" name="save" value="on">
                <label for="save">次回からは自動的にログインする</label>
            </dd>
        </dl>
        <div><input type="submit" value="ログインする" /></div>
    </form>
    </div>
    </main>

</body>
</html>







