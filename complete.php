<?php
    $name = $_POST["name"];
    $email = $_POST["email"];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録 - 完了</title>
</head>
<body>
    <h1>ユーザー登録（3/3）完了</h1>
    <?php
    echo htmlspecialchars($name,ENT_QUOTES,'UTF-8') . "さん、登録が完了しました！<br>";
    echo "確認メールを " . htmlspecialchars($email,ENT_QUOTES,'UTF-8') . " に送信しました。<br>";
    ?>
    <p><a href="input.php">最初に戻る</p>
</body>
</html>