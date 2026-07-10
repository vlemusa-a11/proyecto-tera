<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: publicaciones.php'); exit; }

$publicacion_id = (int) ($_POST['publicacion_id'] ?? 0);
$comentario      = limpiar($_POST['comentario'] ?? '');

if ($publicacion_id && $comentario) {
    $stmt = $pdo->prepare('INSERT INTO publicacion_comentarios (publicacion_id, usuario_id, comentario) VALUES (?, ?, ?)');
    $stmt->execute([$publicacion_id, $_SESSION['usuario_id'], $comentario]);
}

header('Location: publicaciones.php');
exit;
