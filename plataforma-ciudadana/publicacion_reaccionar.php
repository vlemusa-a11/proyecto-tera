<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: publicaciones.php'); exit; }

$publicacion_id = (int) ($_POST['publicacion_id'] ?? 0);
$usuario_id     = $_SESSION['usuario_id'];

$stmt = $pdo->prepare('SELECT id FROM publicacion_likes WHERE publicacion_id = ? AND usuario_id = ?');
$stmt->execute([$publicacion_id, $usuario_id]);

if ($stmt->fetch()) {
    $del = $pdo->prepare('DELETE FROM publicacion_likes WHERE publicacion_id = ? AND usuario_id = ?');
    $del->execute([$publicacion_id, $usuario_id]);
} else {
    $ins = $pdo->prepare('INSERT INTO publicacion_likes (publicacion_id, usuario_id) VALUES (?, ?)');
    $ins->execute([$publicacion_id, $usuario_id]);
}

header('Location: publicaciones.php');
exit;
