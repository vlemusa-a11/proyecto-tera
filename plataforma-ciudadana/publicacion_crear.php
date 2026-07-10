<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: publicaciones.php'); exit; }

$titulo    = limpiar($_POST['titulo'] ?? '');
$categoria = limpiar($_POST['categoria'] ?? '');
$contenido = trim($_POST['contenido'] ?? '');
$lugar     = limpiar($_POST['lugar'] ?? '');
$imagen    = filter_var(trim($_POST['imagen_url'] ?? ''), FILTER_SANITIZE_URL);

$categorias_validas = ['Cultura','Deportes','Seguridad','Obras','Salud','Medio Ambiente'];

if (!$titulo || !$contenido || !in_array($categoria, $categorias_validas, true)) {
    header('Location: publicaciones.php?error=campos');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO publicaciones (titulo, contenido, categoria, imagen_url, lugar, autor_id)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$titulo, $contenido, $categoria, $imagen ?: null, $lugar ?: null, $_SESSION['usuario_id']]);

header('Location: publicaciones.php');
exit;
