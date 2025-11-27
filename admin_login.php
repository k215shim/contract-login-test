<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$data = json_decode(file_get_contents('php://input'), true);
$login_id = $data['login_id'] ?? '';
$password = $data['password'] ?? '';

if (!$login_id || !$password) {
    echo json_encode(['success' => false, 'message' => 'ID と パスワードを入力してください。']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM admins WHERE login_id = :login_id");
$stmt->execute([':login_id' => $login_id]);
$admin = $stmt->fetch();

if (!$admin || !password_verify($password, $admin['password_hash'])) {
    echo json_encode(['success' => false, 'message' => 'ID またはパスワードが正しくありません。']);
    exit;
}

$_SESSION['admin_id'] = $admin['id'];
$_SESSION['admin_login_id'] = $admin['login_id'];

echo json_encode(['success' => true, 'redirect_url' => 'index.php']);

