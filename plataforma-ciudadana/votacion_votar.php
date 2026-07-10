<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: votaciones.php'); exit; }

$votacion_id = (int) ($_POST['votacion_id'] ?? 0);
$opcion_id   = (int) ($_POST['opcion_id'] ?? 0);

if (!$votacion_id || !$opcion_id) {
    header('Location: votaciones.php?id=' . $votacion_id);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO votos (votacion_id, opcion_id, usuario_id) VALUES (?, ?, ?)');
    $stmt->execute([$votacion_id, $opcion_id, $_SESSION['usuario_id']]);
} catch (PDOException $e) {
    // Restricción UNIQUE (votacion_id, usuario_id): el usuario ya votó, se ignora silenciosamente.
}

header('Location: votaciones.php?id=' . $votacion_id);
exit;
