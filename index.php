<?php
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin-login.html');
    exit;
}

$login_id = $_SESSION['admin_login_id'];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>管理者トップ（テスト）</title>
</head>
<body>
  <h1>ログイン成功しています！</h1>
  <p>現在ログイン中の管理者：<strong><?php echo htmlspecialchars($login_id); ?></strong></p>
  <a href="logout.php">ログアウトする</a>
</body>
</html>

