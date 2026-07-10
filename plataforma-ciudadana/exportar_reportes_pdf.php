<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_admin();

$reportes = $pdo->query("
  SELECT r.*, u.nombre, u.apellido FROM reportes r JOIN usuarios u ON u.id = r.usuario_id ORDER BY r.fecha DESC
")->fetchAll();
$total_reportes = count($reportes);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte PDF - Reportes Ciudadanos</title>
<style>
  body{font-family:Arial, sans-serif; padding:30px; color:#111;}
  h1{font-size:18px; margin-bottom:2px;}
  .sub{font-size:12px; color:#555; margin-bottom:18px;}
  table{width:100%; border-collapse:collapse; font-size:11px;}
  th, td{border:1px solid #ddd; padding:6px 8px; text-align:left;}
  th{background:#0f172a; color:#fff;}
  .no-print{margin-bottom:16px;}
  @media print{ .no-print{display:none;} }
</style>
</head>
<body>

<div class="no-print">
  <button onclick="window.print()">Imprimir / Guardar como PDF</button>
</div>

<h1>Municipalidad Los Ángeles · Reportes Ciudadanos</h1>
<div class="sub">Generado el <?= date('d/m/Y H:i') ?> · Total: <?= $total_reportes ?> reportes</div>

<table>
  <thead>
    <tr><th>#</th><th>Categoría</th><th>Departamento</th><th>Descripción</th><th>Estado</th><th>Fecha</th><th>Ciudadano</th></tr>
  </thead>
  <tbody>
    <?php foreach ($reportes as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['categoria']) ?></td>
        <td><?= htmlspecialchars($r['departamento']) ?></td>
        <td><?= htmlspecialchars(mb_strimwidth($r['descripcion'], 0, 80, '...')) ?></td>
        <td><?= htmlspecialchars($r['estado']) ?></td>
        <td><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
        <td><?= htmlspecialchars($r['nombre'] . ' ' . $r['apellido']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<script>window.onload = () => window.print();</script>
</body>
</html>
