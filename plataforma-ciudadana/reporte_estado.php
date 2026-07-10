<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: reportes.php'); exit; }

$reporte_id = (int) ($_POST['reporte_id'] ?? 0);
$estado     = $_POST['estado'] ?? '';
$estados_validos = ['Pendiente','En proceso','Resuelto'];

if ($reporte_id && in_array($estado, $estados_validos, true)) {
    $stmt = $pdo->prepare('UPDATE reportes SET estado = ? WHERE id = ?');
    $stmt->execute([$estado, $reporte_id]);
}

header('Location: reportes.php');
exit;
