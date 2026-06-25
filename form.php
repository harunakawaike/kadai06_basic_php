<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>好きな麺類アンケート</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>🍝好きな麺類アンケート🍜</h1>
        <p>あなたの好きな麺類を教えてください。</p>

    <!-- 入力内容をlist.phpに送る。method="post"はURLを見せずに送る方法 -->
        <form action="list.php" method="post"> 
            <p>
                <label>名前</label><br>
                <input type="text" name="name" required>
            </p>

            <p>
                <label>好きな麺類</label><br>
                <!-- ラジオボタン4つを1つのグループにしている。→１つだけ選べる。 -->
                <label><input type="radio" name="noodle" value="うどん" required> うどん</label><br>
                <label><input type="radio" name="noodle" value="ラーメン" required> ラーメン</label><br>
                <label><input type="radio" name="noodle" value="そうめん" required> そうめん</label><br>
                <label><input type="radio" name="noodle" value="パスタ" required> パスタ</label>
            </p>

            <p>
                <label>理由</label><br>
                <!-- textarea name="reason"→理由を複数行でかける入力欄。requiredは未入力のまま送信できないようにする設定 -->
                <textarea name="reason" rows="4" cols="30" required></textarea>
            </p>

            <button type="submit">送信する</button>
        </form>
    </main>
</body>
</html>