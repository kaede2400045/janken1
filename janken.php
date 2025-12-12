<?php

// 1. 定数と変数
// じゃんけんの手を定義
const ROCK = 0; // グー
const PAPER = 1; // パー
const SCISSORS = 2; // チョキ

$hands = [
    ROCK => 'グー',
    PAPER => 'パー',
    SCISSORS => 'チョキ',
];

// 2. ゲームロジック
// コンピュータの手をランダムに決定
$computer_hand = array_rand($hands);

// 人間の手をランダムに決定（今回はユーザー入力ではなく、シミュレーションのためランダムにしています）
// ※ 実際にユーザーに手を選ばせる場合は、GETまたはPOSTリクエストで値を受け取る必要があります。
$user_hand = array_rand($hands); 

// 勝敗判定ロジック
// (コンピュータの手 - 人間の手 + 3) を 3 で割った余りで判定
// 余り 0: あいこ
// 余り 1: コンピュータの勝ち（人間の負け）
// 余り 2: 人間の勝ち（コンピュータの負け）
$result_code = ($computer_hand - $user_hand + 3) % 3;

$result_message = '';
switch ($result_code) {
    case 0:
        $result_message = 'あいこです！';
        break;
    case 1:
        $result_message = 'コンピュータの勝ち！あなたの負けです。';
        break;
    case 2:
        $result_message = 'あなたの勝ち！コンピュータの負けです。';
        break;
}

// 3. HTML出力
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>じゃんけんゲーム</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 50px;
        }
        .container {
            max-width: 400px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
        }
        p {
            font-size: 1.1em;
            margin: 15px 0;
        }
        .hand {
            font-size: 1.5em;
            font-weight: bold;
            color: #007bff;
        }
        .result {
            font-size: 1.8em;
            font-weight: bold;
            color: <?php 
                if ($result_code === 2) echo '#28a745'; // 勝ち: 緑
                else if ($result_code === 1) echo '#dc3545'; // 負け: 赤
                else echo '#ffc107'; // あいこ: 黄
            ?>;
            padding: 10px;
            border: 2px solid;
            margin-top: 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✊ じゃんけんゲーム ✋</h1>
        <hr>

        <p>あなたの手: <span class="hand"><?= $hands[$user_hand] ?></span></p>
        <p>コンピュータの手: <span class="hand"><?= $hands[$computer_hand] ?></span></p>

        <div class="result">
            <?= $result_message ?>
        </div>
        
        <p style="margin-top: 30px;">
            もう一度勝負する: 
            <button onclick="window.location.reload();">リロード</button>
        </p>
    </div>
</body>
</html>
