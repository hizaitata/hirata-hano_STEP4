<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>フォーム入力</title>
</head>
<body>
    <h1>フォーム入力</h1>
    <form action="confirm.php" method="post">
        <label for="name">名前:</label>
        <input type="text" id="name" name="name" required pattern="[\u3041-\u30FA\u4E00-\u9FFF\u0041-\u005A\u0061-\u007A]+" title="ひらがな・カタカナ・漢字・英字のみ入力できます">

        <label for="age">年齢:</label>
        <input type="number" id="age" name="age" required min="0" max="150" step="1" inputmode="numeric" pattern="^[0-9]+$" title="0から150までの数字を入力してください" oninput="if (this.value < 0) this.value = 0; if (this.value > 150) this.value = 150;">

        <label for="phone">電話番号:</label>
        <input type="tel" id="phone" name="phone" required pattern="^[0-9-]+$" title="半角数字とハイフンのみ使用できます">

        <label for="email">メールアドレス:</label>
        <input type="email" id="email" name="email" required>

        <label for="address">住所:</label>
        <input type="text" id="address" name="address" required pattern="^[\p{Hiragana}\p{Katakana}\p{Han}A-Za-z0-9\s-]+$" title="ひらがな・カタカナ・漢字・英字・数字・ハイフンのみ入力できます">

        <label for="question">質問:</label>
        <textarea id="question" name="question" required></textarea>

        <label for="gender">性別:</label>
        <select id="gender" name="gender" required>
            <option value="male">男性</option>
            <option value="female">女性</option>
        </select>

        <button type="submit" >送信</button>
    </form>
</body>
</html>