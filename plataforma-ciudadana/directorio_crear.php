<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: directorio.php'); exit; }

$nombre_negocio = limpiar($_POST['nombre_negocio'] ?? '');
$propietario    = limpiar($_POST['propietario'] ?? '');
$rubro          = limpiar($_POST['rubro'] ?? '');
$descripcion    = trim($_POST['descripcion'] ?? '');
$sector         = limpiar($_POST['sector'] ?? '');
$horario        = limpiar($_POST['horario'] ?? '');
$telefono       = limpiar($_POST['telefono'] ?? '');
$correo         = filter_var(trim($_POST['correo'] ?? ''), FILTER_SANITIZE_EMAIL);
$direccion      = limpiar($_POST['direccion'] ?? '');
$redes          = limpiar($_POST['redes_sociales'] ?? '');

if (!$nombre_negocio || !$propietario || !$rubro) {
    header('Location: directorio.php?error=campos');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO emprendedores (nombre_negocio, propietario, rubro, descripcion, direccion, sector, telefono, correo, redes_sociales, horario)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$nombre_negocio, $propietario, $rubro, $descripcion ?: null, $direccion ?: null, $sector ?: null, $telefono ?: null, $correo ?: null, $redes ?: null, $horario ?: null]);

header('Location: directorio.php');
exit;
