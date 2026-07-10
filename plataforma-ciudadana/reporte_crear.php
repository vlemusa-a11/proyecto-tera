<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: reportes.php'); exit; }

$categorias_validas = ['Obras','Aseo y Ornato','Seguridad','Tránsito'];
$mapa_depto = [
    'Obras'         => 'Dir. de Obras Municipales',
    'Aseo y Ornato' => 'Dir. de Aseo y Ornato',
    'Seguridad'     => 'Dir. de Seguridad Pública',
    'Tránsito'      => 'Dir. de Tránsito',
];

$categoria   = limpiar($_POST['categoria'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$direccion   = limpiar($_POST['direccion'] ?? '');
$latitud     = (float) ($_POST['latitud'] ?? 0);
$longitud    = (float) ($_POST['longitud'] ?? 0);
$imagen      = filter_var(trim($_POST['imagen_url'] ?? ''), FILTER_SANITIZE_URL);

if (!in_array($categoria, $categorias_validas, true) || !$descripcion || !$latitud || !$longitud) {
    header('Location: reportes.php?error=campos');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO reportes (usuario_id, categoria, departamento, descripcion, direccion, latitud, longitud, imagen_url)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    $_SESSION['usuario_id'], $categoria, $mapa_depto[$categoria],
    $descripcion, $direccion ?: null, $latitud, $longitud, $imagen ?: null,
]);

header('Location: reportes.php');
exit;
