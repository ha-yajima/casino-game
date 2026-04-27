<?php
session_start();
require('dbconnect.php');

// --- 関数定義 ---
function calculateTotal($hand) {
    $total = array_sum($hand);
    while ($total > 21 && in_array(11, $hand)) {
        foreach ($hand as $key => $val) {
            if ($val == 11) {
                $hand[$key] = 1;
                break;
            }
        }
        $total = array_sum($hand);
    }
    return $total;
}

// --- 初期変数準備 ---
$msg = "掛け金を選んでスタートしてください。";
$diff = 0;
$win_add = 0;
$is_blackjack = false; // ★【重要】ここで初期化。これでエラーが消えます。

// セッションの状態を安全に取得
if (!isset($_SESSION['game_over'])) $_SESSION['game_over'] = true;
if (!isset($_SESSION['player_hand'])) $_SESSION['player_hand'] = [];
if (!isset($_SESSION['dealer_hand'])) $_SESSION['dealer_hand'] = [];

// 最新ポイント取得
$m = $db->prepare('SELECT point FROM members WHERE id=?');
$m->execute([$_SESSION['id']]);
$member = $m->fetch();

// --- ロジック1：リスタート ---
if (isset($_POST['restart'])) {
    $_SESSION['player_hand'] = [];
    $_SESSION['dealer_hand'] = [];
    $_SESSION['game_over'] = true;
}

// --- ロジック2：ゲーム開始 (Bet) ---
if (isset($_POST['bet'])) {
    $bet = (int)$_POST['bet_amount'];
    if ($bet % 100 !== 0) {
        $msg = "掛け金は100単位で指定してください。";
    } elseif ($bet > $member['point']) {
        $msg = "所持金が足りません。";
    } else {
        $_SESSION['bet_amount'] = $bet;
        $_SESSION['player_hand'] = [rand(1, 11), rand(1, 11)];
        $_SESSION['dealer_hand'] = [rand(1, 11), rand(1, 11)];
        $_SESSION['game_over'] = false;
        $msg = "勝負開始！HitかStandを選んでください。";

        // ★開始直後のブラックジャック判定
        if (calculateTotal($_SESSION['player_hand']) === 21) {
            $is_blackjack = true;
            $msg = "ブラックジャック！！";
            $diff = round($_SESSION['bet_amount'] * 1.5);
            $win_add = 1;
            $_SESSION['game_over'] = true; // 即終了
        }
    }
}

// --- ロジック3：カードを引く (Hit) ---
if (isset($_POST['hit']) && !$_SESSION['game_over']) {
    $_SESSION['player_hand'][] = rand(1, 11);
    if (calculateTotal($_SESSION['player_hand']) > 21) {
        $msg = "バースト！あなたの負けです。";
        $diff = -$_SESSION['bet_amount'];
        $_SESSION['game_over'] = true;
    }
}

// --- ロジック4：勝負 (Stand) ---
if (isset($_POST['stand']) && !$_SESSION['game_over']) {
    $player_total = calculateTotal($_SESSION['player_hand']);
    $dealer_total = calculateTotal($_SESSION['dealer_hand']);

    while ($dealer_total < 17) {
        $_SESSION['dealer_hand'][] = rand(1, 11);
        $dealer_total = calculateTotal($_SESSION['dealer_hand']);
    }

    if ($dealer_total > 21 || $player_total > $dealer_total) {
        $msg = "勝ち！";
        $diff = $_SESSION['bet_amount'];
        $win_add = 1;
    } elseif ($player_total < $dealer_total) {
        $msg = "負け...";
        $diff = -$_SESSION['bet_amount'];
    } else {
        $msg = "引き分け（プッシュ）。";
        $diff = 0;
    }
    $_SESSION['game_over'] = true;
}

// --- ロジック5：DB更新と履歴保存 ---
if ($_SESSION['game_over'] && $diff !== 0) {
    $db->prepare('UPDATE members SET point=point+?, win_count=win_count+?, total_profit=total_profit+? WHERE id=?')
       ->execute([$diff, $win_add, $diff, $_SESSION['id']]);
    
    $db->prepare("INSERT INTO game_history (member_id, game_name, change_amount) VALUES (?, ?, ?)")
       ->execute([$_SESSION['id'], 'Blackjack', $diff]);

    // 更新後のポイントを反映
    $member['point'] += $diff;
    
}

// --- HTML表示用の最終整理（ここが重要） ---
$is_game_over = $_SESSION['game_over'];
$current_player_hand = $_SESSION['player_hand'];
$current_dealer_hand = $_SESSION['dealer_hand'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブラックジャック</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    

<div class="container">
    <h1>ブラックジャック</h1>
    <p>♠手札の合計を「21」に近づけましょう。</p>
    <div class="point-display">所持金: <strong><?= number_format($member['point']) ?></strong> pt
        <?php if ($is_game_over && $diff !== 0): ?>
            <span class="<?= $diff > 0 ? 'profit-plus' : 'profit-minus' ?>">
                (<?= ($diff > 0 ? '+' : '') . number_format($diff) ?>)
            </span>
        <?php endif; ?>
    </div>

    <div id="help-trigger" style="width: 40px; cursor: pointer; fill: #d4af37;">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
        <path d="M320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM320 240C302.3 240 288 254.3 288 272C288 285.3 277.3 296 264 296C250.7 296 240 285.3 240 272C240 227.8 275.8 192 320 192C364.2 192 400 227.8 400 272C400 319.2 364 339.2 344 346.5L344 350.3C344 363.6 333.3 374.3 320 374.3C306.7 374.3 296 363.6 296 350.3L296 342.2C296 321.7 310.8 307 326.1 302C332.5 299.9 339.3 296.5 344.3 291.7C348.6 287.5 352 281.7 352 272.1C352 254.4 337.7 240.1 320 240.1zM288 432C288 414.3 302.3 400 320 400C337.7 400 352 414.3 352 432C352 449.7 337.7 464 320 464C302.3 464 288 449.7 288 432z"/></svg>
    </div>

    <div id="help-modal" style="display: none; background: rgba(0,0,0,0.8); position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 1000;">
        <div class="container" style="margin-top: 50px; position: relative;">
            <h2>遊び方ガイド</h2>
            <p style="text-align: left;">
    目標: 手札の合計を「21」に近づけましょう。21を超えると「バースト」で即敗北です。<br>
    <span style="font-size: 14px">カードの数え方: 2〜10はそのまま、J・Q・Kは「10」、**A（エース）は「1または11」**として都合の良い方で自動計算されます。<br>
    ディーラーのルール: ディーラーは合計が「17」以上になるまで必ずカードを引きます。相手がバーストするのを待つのも戦略です！</span></p>
            <button onclick="document.getElementById('help-modal').style.display='none'">閉じる</button>
        </div>
    </div>
    
    <?php 
    $result_class = "";
    if (strpos($msg, '勝ち') !== false) $result_class = "win" ;
    if (strpos($msg, '負け') !== false || strpos($msg, 'バースト') !== false) $result_class = "lose";
    ?>
    <div class="result-box <?= $result_class ?>"><?= htmlspecialchars($msg) ?></div>
    <?php 
    // HTML表示用の最終確認
    $current_player_hand = $_SESSION['player_hand'] ?? [];
    // $is_game_over = $_SESSION['game_over'] ?? true;

    // $diff が未定義（プレイ中）の場合は 0 にしておく
    if (!isset($diff)) {
        $diff = 0;
    }
    ?>
    <?php if ($is_blackjack): ?>
                <h2 class="text-blackjack">✨ BLACKJACK !! ✨</h2>
                <p class="diff-amount-special">+<?= number_format($diff) ?> pt</p>
            <?php endif; ?>

    <?php if (!empty($current_player_hand)): ?>
        <div class="hand-area">
            <p>あなたの手札合計: <span class="total-num"><?= calculateTotal($current_player_hand) ?></span></p>
            <?php foreach($current_player_hand as $card): ?>
                <div class="card"><span>&hearts;</span><?= $card ?></div>
            <?php endforeach; ?>
        </div>
        <br>
        <div class="dealer-hand">
            <p>ディーラーの手札</p>
            <?php if (!$is_game_over): ?>
                <div class="card"><span>&hearts;</span><?= $_SESSION['dealer_hand'][0] ?></div>
                <div class="card" style="background-color: #ccc;">？</div>
            <?php else: ?>
                <?php foreach($_SESSION['dealer_hand'] as $card): ?>
                    <div class="card"><span>&hearts;</span><?= $card ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!$is_game_over): ?>
            <form method="post">
                <input type="submit" name="hit" value="もう一枚引く (Hit)">
                <input type="submit" name="stand" value="これで勝負！ (Stand)">
            </form>
        <?php else: ?>
            <div class="result-overlay">
                <?php if ($diff > 0): ?>
                    <h2 class="text-win">YOU WIN!</h2>
                    <p>
                        あなた: <span class="total-num"><?= calculateTotal($current_player_hand) ?></span>
                        ディーラー: <span class="total-num"><?= calculateTotal($current_dealer_hand) ?></span>
                    </p>
                    <p class="diff-amount">+<?= number_format($diff) ?> pt</p>
                <?php elseif ($diff < 0): ?>
                    <h2 class="text-lose">YOU LOSE...</h2>
                    <p>
                        あなた: <span class="total-num"><?= calculateTotal($current_player_hand) ?></span>
                        ディーラー: <span class="total-num"><?= calculateTotal($current_dealer_hand) ?></span>
                    </p>
                    <p class="diff-amount"><?= number_format($diff) ?> pt</p>
                <?php else: ?>
                    <h2 class="text-draw">PUSH (DRAW)</h2>
                    <p>
                        あなた: <span class="total-num"><?= calculateTotal($current_player_hand) ?></span>
                        ディーラー: <span class="total-num"><?= calculateTotal($current_dealer_hand) ?></span>
                    </p>
                    <p class="diff-amount">±0 pt</p>
                <?php endif; ?>
            </div>

            <form method="post">
                <input type="submit" name="restart" value="次へ進む" class="btn-next">
            </form>
        <?php endif; ?>

        <?php else: ?>
            <form method="post">
                <label>いくら賭けますか？</label>
                <input type="number" name="bet_amount" value="1000" step="100" min="100" max="<?= $member['point'] ?>">
                <input type="submit" name="bet" value="勝負を始める">
            </form>
        <?php endif; ?>

        

        <?php if ($member['point'] < 100): ?>
            <div class="help-box alert">
                <p>⚠️ 所持ポイントがなくなりました！</p>
                <p>「ポイントチャージ」から無料で軍資金（500pt）を補充して復活しましょう！</p>
                <a href="kakin.php" class="btn-charge">チャージしに行く</a>
            </div>
        <?php endif; ?>
    
        <hr>
        <a class="back" href="index.php">ロビーに戻る</a>
    </div>

</body>

<script>
document.getElementById('help-trigger').onclick = function() {
    document.getElementById('help-modal').style.display = 'block';
};
</script>

</html>