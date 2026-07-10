<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: votaciones.php'); exit; }

$titulo       = limpiar($_POST['titulo'] ?? '');
$categoria    = limpiar($_POST['categoria'] ?? '');
$descripcion  = trim($_POST['descripcion'] ?? '');
$fecha_cierre = $_POST['fecha_cierre'] ?? '';
$opciones_raw = trim($_POST['opciones'] ?? '');
$opciones     = array_filter(array_map('trim', explode("\n", $opciones_raw)));

if (!$titulo || !$categoria || !$descripcion || !$fecha_cierre || count($opciones) < 2) {
    header('Location: votaciones.php?error=campos');
    exit;
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('INSERT INTO votaciones (titulo, descripcion, categoria, fecha_cierre) VALUES (?, ?, ?, ?)');
    $stmt->execute([$titulo, $descripcion, $categoria, $fecha_cierre]);
    $votacion_id = $pdo->lastInsertId();

    $insOpcion = $pdo->prepare('INSERT INTO votacion_opciones (votacion_id, texto_opcion) VALUES (?, ?)');
    foreach ($opciones as $texto) {
        $insOpcion->execute([$votacion_id, limpiar($texto)]);
    }

    $pdo->commit();
    header('Location: votaciones.php?id=' . $votacion_id);
    exit;
} catch (PDOException $e) {
    $pdo->rollBack();
    header('Location: votaciones.php?error=servidor');
    exit;
}
