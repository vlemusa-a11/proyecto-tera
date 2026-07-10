<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_admin();

$reportes = $pdo->query("
  SELECT r.id, r.categoria, r.departamento, r.descripcion, r.direccion, r.latitud, r.longitud,
         r.estado, r.fecha, u.nombre, u.apellido
  FROM reportes r JOIN usuarios u ON u.id = r.usuario_id
  ORDER BY r.fecha DESC
")->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="reportes_ciudadanos_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fputs($out, "\xEF\xBB\xBF"); // BOM para que Excel abra bien los acentos
fputcsv($out, ['ID','Categoría','Departamento','Descripción','Dirección','Latitud','Longitud','Estado','Fecha','Ciudadano'], ';');

foreach ($reportes as $r) {
    fputcsv($out, [
        $r['id'], $r['categoria'], $r['departamento'], $r['descripcion'], $r['direccion'],
        $r['latitud'], $r['longitud'], $r['estado'], $r['fecha'], $r['nombre'] . ' ' . $r['apellido'],
    ], ';');
}
fclose($out);
exit;
