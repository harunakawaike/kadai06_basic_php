<?php
// フォームから送られた値を受け取る
$name = $_POST['name'] ?? '';
$noodle = $_POST['noodle'] ?? ''; //値がなかったときに空文字を入れる
$reason = $_POST['reason'] ?? '';

// 空白を前後から取り除く
$name = trim($name); //先頭と末尾の空白を消す。うっかりスペースを入れるのを防ぎやすい
$noodle = trim($noodle);
$reason = trim($reason);

// CSVファイル名
$file = __DIR__ . '/data.csv';

// 送信されたときだけ保存する
if ($_SERVER['REQUEST_METHOD'] === 'POST') { //フォームを送信された時だけ保存。ただ一覧を開いただけでは保存しない。
  // CSVとして1行分を作る
  $fp = fopen($file, 'a');//data.csvを追記モードで開く。既存データは消さず後ろに足していく
  fputcsv($fp, [$name, $noodle, $reason]);//１件分をcsvで保存する。これで１行ずつ増えていく。
  fclose($fp);
}

// CSVを読み込んで一覧にする
$rows = [];
if (file_exists($file)) { //csvファイルがあるか確認している。
  $fp = fopen($file, 'r');
  while (($data = fgetcsv($fp)) !== false) { //csvを１行ずつ読み取る
    $rows[] = $data;
  }
  fclose($fp);
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>好きな麺類アンケート一覧</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <h1>回答一覧</h1>

    <p><a href="form.php">入力画面に戻る</a></p>

    <ol class="list">
      <?php foreach ($rows as $row): ?>
        <li class="list-item">
          <span class="list-number"></span>
          <div class="list-content">
            <p class="list-name"><?php echo htmlspecialchars($row[0]); ?></p>
            <p class="list-noodle"><?php echo htmlspecialchars($row[1]); ?></p>
            <p class="list-reason"><?php echo nl2br(htmlspecialchars($row[2] ?? '')); ?></p>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
  </main>
</body>
</html>