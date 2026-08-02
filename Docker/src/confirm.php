<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form.php"); // ※入力フォームのファイル名に合わせて変更してください
    exit;
}

// 送信されたデータを取得し、XSS対策（htmlspecialchars）を行う関数
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$name     = isset($_POST['name']) ? h(trim($_POST['name'])) : '';
$age      = isset($_POST['age']) ? h(trim($_POST['age'])) : '';
$phone    = isset($_POST['phone']) ? h($_POST['phone']) : '';
$email    = isset($_POST['email']) ? h($_POST['email']) : '';
$address  = isset($_POST['address']) ? h($_POST['address']) : '';
$question = isset($_POST['question']) ? h($_POST['question']) : '';
$gender   = isset($_POST['gender']) ? h($_POST['gender']) : '';

if ($name === '') {
    die('名前を入力してください。');
}
else if (!preg_match('/^[\p{Hiragana}\p{Katakana}\p{Han}A-Za-z]+$/u', $name)) {
    die('名前はひらがな・カタカナ・漢字・英字のみ使用できます。');
}
else if ($age === '') {
    die('年齢を入力してください。');
}
else if (!preg_match('/^[0-9]+$/', $age) || (int)$age < 0 || (int)$age > 150) {
    die('年齢は0から150の範囲で入力してください。');
}
else if (!preg_match('/^[0-9-]+$/', $phone)) {
    die('電話番号は半角数字とハイフンのみ使用できます。');
}
else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('メールアドレスの形式が正しくありません。');
}
else if (!preg_match('/^[\p{Hiragana}\p{Katakana}\p{Han}A-Za-z0-9\s-]+$/u', $address)) {
    die('住所はひらがな・カタカナ・漢字・英字・半角数字・ハイフンのみ使用できます。');
}

// 性別の表示用変換
$gender_text = '';
if ($gender === 'male') {
    $gender_text = '男性';
} elseif ($gender === 'female') {
    $gender_text = '女性';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>入力内容の確認</title>
</head>
<body>
    <div class="confirm-container">
        <h1>入力内容の確認</h1>
        <p class="confirm-lead">以下の内容でよろしければ「送信する」ボタンを押してください。</p>

        <dl class="confirm-list">
            <dt>名前:</dt>
            <dd><?php echo $name; ?></dd>

            <dt>年齢:</dt>
            <dd><?php echo $age; ?> 歳</dd>

            <dt>電話番号:</dt>
            <dd><?php echo $phone; ?></dd>

            <dt>メールアドレス:</dt>
            <dd><?php echo $email; ?></dd>

            <dt>住所:</dt>
            <dd><?php echo $address; ?></dd>

            <dt>質問:</dt>
            <dd><?php echo nl2br($question); ?></dd>

            <dt>性別:</dt>
            <dd><?php echo $gender_text; ?></dd>
        </dl>

    
        <form action="complete.php" method="post" class="confirm-form">
            <input type="hidden" name="name" value="<?php echo $name; ?>">
            <input type="hidden" name="age" value="<?php echo $age; ?>">
            <input type="hidden" name="phone" value="<?php echo $phone; ?>">
            <input type="hidden" name="email" value="<?php echo $email; ?>">
            <input type="hidden" name="address" value="<?php echo $address; ?>">
            <input type="hidden" name="question" value="<?php echo $question; ?>">
            <input type="hidden" name="gender" value="<?php echo $gender; ?>">

            <div class="button-group">
                <button type="button" onclick="history.back();" class="btn-back">戻る</button>
                <button type="submit" class="btn-submit">送信する</button>
            </div>
        </form>
    </div>
</body>
</html>