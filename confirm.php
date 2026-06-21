<?php
    $name = $_POST["name"];
    $email = $_POST["email"];
    $age = $_POST["age"];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録 - 確認</title>
    <style>
        .user-table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .user-table td {
            border: 3px double #ccc;
            padding: 10px;
        }
        .user-table td:nth-child(1){
            text-align:center;
        }
        .user-table td:nth-child(2){
            text-align:left;
        }
    </style>
</head>
<body>
    <h1>ユーザー登録（2/3）確認</h1>
    <p>以下の内容で登録します。よろしいですか？</p><br>
    <table class="user-table">
        <tr>
            <td>お名前</td>
            <td><?php echo htmlspecialchars($name,ENT_QUOTES,'UTF-8'); ?></td>
        </tr>
        <tr>
            <td>メールアドレス</td>
            <td><?php echo htmlspecialchars($email,ENT_QUOTES,'UTF-8'); ?></td>
        </tr>
        <tr>
            <td>年齢</td>
            <td><?php echo htmlspecialchars($age,ENT_QUOTES,'UTF-8') . "歳"; ?></td>
        </tr>
    </table>
    <br>
    <form action="complete.php" method="post">
        <?php
        echo "<input type='hidden' name='name' value='" . htmlspecialchars($name,ENT_QUOTES,'UTF-8') . "'>";
        echo "<input type='hidden' name='email' value='" . htmlspecialchars($email,ENT_QUOTES,'UTF-8') . "'>";
        ?>
        <button type="button" onclick="history.back()">戻る</button>
        <button type="submit">登録する</button>
    </from></span>
</body>
</html>