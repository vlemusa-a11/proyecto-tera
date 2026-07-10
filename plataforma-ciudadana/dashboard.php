<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_admin();

$page_title = 'Dashboard Analítico';

$total_reportes    = (int) $pdo->query("SELECT COUNT(*) c FROM reportes")->fetch()['c'];
$total_votaciones  = (int) $pdo->query("SELECT COUNT(*) c FROM votaciones WHERE fecha_cierre >= CURDATE()")->fetch()['c'];
$total_publicaciones = (int) $pdo->query("SELECT COUNT(*) c FROM publicaciones WHERE MONTH(fecha)=MONTH(CURDATE())")->fetch()['c'];
$total_emprendedores = (int) $pdo->query("SELECT COUNT(*) c FROM emprendedores")->fetch()['c'];
$total_participantes  = (int) $pdo->query("SELECT COUNT(DISTINCT usuario_id) c FROM votos")->fetch()['c'];

$reportes_categoria = $pdo->query("SELECT categoria, COUNT(*) c FROM reportes GROUP BY categoria")->fetchAll(PDO::FETCH_KEY_PAIR);
$reportes_estado    = $pdo->query("SELECT estado, COUNT(*) c FROM reportes GROUP BY estado")->fetchAll(PDO::FETCH_KEY_PAIR);

$evolucion = $pdo->query("
  SELECT DATE_FORMAT(fecha,'%Y-%m') mes, COUNT(*) c FROM reportes
  WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY mes ORDER BY mes
")->fetchAll(PDO::FETCH_KEY_PAIR);
$evolucion_votos = $pdo->query("
  SELECT DATE_FORMAT(fecha,'%Y-%m') mes, COUNT(*) c FROM votos
  WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY mes ORDER BY mes
")->fetchAll(PDO::FETCH_KEY_PAIR);

$ranking = $pdo->query("
  SELECT COALESCE(e.sector, 'Sin sector') AS sector, COUNT(*) participaciones
  FROM emprendedores e GROUP BY sector ORDER BY participaciones DESC LIMIT 6
")->fetchAll();

$top_publicaciones = $pdo->query("
  SELECT p.titulo, p.categoria,
    (SELECT COUNT(*) FROM publicacion_likes l WHERE l.publicacion_id=p.id) +
    (SELECT COUNT(*) FROM publicacion_comentarios c WHERE c.publicacion_id=p.id) AS interacciones
  FROM publicaciones p ORDER BY interacciones DESC LIMIT 4
")->fetchAll();

require __DIR__ . '/includes/layout_top.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Dashboard Analítico Municipal</h1>
    <?php
    $meses_es = [1=>'enero',2=>'febrero',3=>'marzo',4=>'abril',5=>'mayo',6=>'junio',7=>'julio',8=>'agosto',9=>'septiembre',10=>'octubre',11=>'noviembre',12=>'diciembre'];
    $fecha_hoy = (int) date('j') . ' de ' . $meses_es[(int) date('n')] . ' de ' . date('Y');
    ?>
    <div class="page-subtitle">Datos actualizados al <?= $fecha_hoy ?></div>
  </div>
  <div class="d-flex gap-2">
    <a href="exportar_reportes_csv.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Excel / CSV</a>
    <a href="exportar_reportes_pdf.php" target="_blank" class="btn btn-dark btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= $total_reportes ?></div><div class="stat-label">Reportes Ciudadanos</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= $total_votaciones ?></div><div class="stat-label">Votaciones Activas</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= $total_publicaciones ?></div><div class="stat-label">Publicaciones este mes</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= $total_emprendedores ?></div><div class="stat-label">Emprendedores registrados</div></div></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <div class="card-app p-3">
      <div class="fw-semibold mb-2" style="font-size:13.5px;">Reportes por Categoría</div>
      <canvas id="chartCategoria" height="180"></canvas>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card-app p-3">
      <div class="fw-semibold mb-2" style="font-size:13.5px;">Estado de Reportes</div>
      <canvas id="chartEstado" height="180"></canvas>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-7">
    <div class="card-app p-3">
      <div class="fw-semibold mb-2" style="font-size:13.5px;">Evolución de Interacción Ciudadana</div>
      <canvas id="chartEvolucion" height="150"></canvas>
    </div>
  </div>
  <div class="col-md-5">
    <div class="card-app p-3">
      <div class="fw-semibold mb-2" style="font-size:13.5px;">Publicaciones más populares</div>
      <?php foreach ($top_publicaciones as $i => $tp): ?>
        <div class="d-flex justify-content-between align-items-center border-bottom py-2" style="font-size:12.5px;">
          <div><?= $i+1 ?>. <?= htmlspecialchars($tp['titulo']) ?><br><span class="cat-badge cat-<?= slug_clase($tp['categoria']) ?>" style="font-size:9.5px;"><?= htmlspecialchars($tp['categoria']) ?></span></div>
          <div class="text-muted"><i class="bi bi-graph-up"></i> <?= $tp['interacciones'] ?></div>
        </div>
      <?php endforeach; ?>
      <?php if (!$top_publicaciones): ?><div class="text-muted" style="font-size:12.5px;">Aún no hay publicaciones.</div><?php endif; ?>
    </div>
  </div>
</div>

<div class="card-app p-3">
  <div class="d-flex justify-content-between mb-2"><div class="fw-semibold" style="font-size:13.5px;">Ranking de Participación por Sector</div><span class="text-muted" style="font-size:12px;"><?= count($ranking) ?> sectores</span></div>
  <table class="table table-app">
    <thead><tr><th>#</th><th>Sector</th><th>Emprendedores</th></tr></thead>
    <tbody>
      <?php foreach ($ranking as $i => $row): ?>
        <tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($row['sector']) ?></td><td><?= $row['participaciones'] ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$ranking): ?><tr><td colspan="3" class="text-muted text-center py-3">Sin datos aún.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartCategoria'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_keys($reportes_categoria)) ?>,
    datasets: [{ data: <?= json_encode(array_values($reportes_categoria)) ?>, backgroundColor: ['#f59e0b','#22c55e','#ef4444','#3b82f6','#8b5cf6'] }]
  },
  options: { plugins: { legend: { display: false } } }
});
new Chart(document.getElementById('chartEstado'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode(array_keys($reportes_estado)) ?>,
    datasets: [{ data: <?= json_encode(array_values($reportes_estado)) ?>, backgroundColor: ['#f97316','#3b82f6','#22c55e'] }]
  }
});
new Chart(document.getElementById('chartEvolucion'), {
  type: 'line',
  data: {
    labels: <?= json_encode(array_keys($evolucion)) ?>,
    datasets: [
      { label: 'Reportes', data: <?= json_encode(array_values($evolucion)) ?>, borderColor: '#f97316', tension: .3 },
      { label: 'Votos', data: <?= json_encode(array_values($evolucion_votos)) ?>, borderColor: '#3b82f6', tension: .3 }
    ]
  }
});
</script>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
