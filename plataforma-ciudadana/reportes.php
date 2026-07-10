<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_login();

$page_title  = 'Reportes';
$categorias  = ['Obras','Aseo y Ornato','Seguridad','Tránsito'];
$estados     = ['Pendiente','En proceso','Resuelto'];

$f_cat    = $_GET['categoria'] ?? '';
$f_estado = $_GET['estado'] ?? '';
$solo_mio = isset($_GET['mios']);

$sql = "SELECT r.*, u.nombre, u.apellido FROM reportes r JOIN usuarios u ON u.id = r.usuario_id WHERE 1=1";
$params = [];
if ($f_cat && in_array($f_cat, $categorias, true))    { $sql .= " AND r.categoria = ?"; $params[] = $f_cat; }
if ($f_estado && in_array($f_estado, $estados, true)) { $sql .= " AND r.estado = ?";    $params[] = $f_estado; }
if ($solo_mio) { $sql .= " AND r.usuario_id = ?"; $params[] = $_SESSION['usuario_id']; }
$sql .= " ORDER BY r.fecha DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reportes = $stmt->fetchAll();

$conteo = $pdo->query("SELECT estado, COUNT(*) c FROM reportes GROUP BY estado")->fetchAll(PDO::FETCH_KEY_PAIR);

require __DIR__ . '/includes/layout_top.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Reportes Ciudadanos</h1>
    <div class="page-subtitle">
      <?= $conteo['Pendiente'] ?? 0 ?> pendientes · <?= $conteo['En proceso'] ?? 0 ?> en proceso · <?= $conteo['Resuelto'] ?? 0 ?> resueltos
    </div>
  </div>
  <button class="btn-dark-app" data-bs-toggle="modal" data-bs-target="#modalNuevoReporte"><i class="bi bi-plus-lg me-1"></i>Nuevo reporte</button>
</div>

<div class="filter-pills">
  <a href="reportes.php" class="<?= !$f_cat && !$f_estado && !$solo_mio ? 'active' : '' ?>">Todas categorías</a>
  <?php foreach ($categorias as $c): ?>
    <a href="reportes.php?categoria=<?= urlencode($c) ?>" class="<?= $f_cat === $c ? 'active' : '' ?>"><?= htmlspecialchars($c) ?></a>
  <?php endforeach; ?>
</div>
<div class="filter-pills">
  <a href="reportes.php" class="<?= !$f_estado ? 'active' : '' ?>">Todos estados</a>
  <?php foreach ($estados as $e): ?>
    <a href="reportes.php?estado=<?= urlencode($e) ?>" class="<?= $f_estado === $e ? 'active' : '' ?>"><?= htmlspecialchars($e) ?></a>
  <?php endforeach; ?>
  <a href="reportes.php?mios=1" class="<?= $solo_mio ? 'active' : '' ?>"><i class="bi bi-person"></i> Mis reportes</a>
</div>

<?php if (!$reportes): ?>
  <div class="card-app p-4 text-center text-muted">No hay reportes con estos filtros.</div>
<?php endif; ?>

<?php foreach ($reportes as $r): ?>
  <div class="card-app p-3">
    <div class="d-flex justify-content-between align-items-start">
      <div>
        <span class="cat-badge cat-<?= slug_clase($r['categoria']) ?>"><?= htmlspecialchars($r['categoria']) ?></span>
        <div class="fw-semibold mt-2"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($r['direccion'] ?: ($r['latitud'] . ', ' . $r['longitud'])) ?></div>
        <p class="mb-1 mt-1" style="font-size:13.5px; color:#374151;"><?= nl2br(htmlspecialchars($r['descripcion'])) ?></p>
        <div style="font-size:11.5px; color:#9ca3af;">Reportado por <?= htmlspecialchars($r['nombre']) ?> · <?= htmlspecialchars($r['departamento']) ?> · <?= date('d/m/Y', strtotime($r['fecha'])) ?></div>
      </div>
      <div class="text-end">
        <span class="estado-pill estado-<?= slug_clase($r['estado']) ?>"><?= htmlspecialchars($r['estado']) ?></span>
        <?php if (es_admin()): ?>
          <form method="POST" action="reporte_estado.php" class="mt-2">
            <input type="hidden" name="reporte_id" value="<?= $r['id'] ?>">
            <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()" style="font-size:11.5px;">
              <?php foreach ($estados as $e): ?>
                <option value="<?= $e ?>" <?= $r['estado'] === $e ? 'selected' : '' ?>><?= $e ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        <?php endif; ?>
      </div>
    </div>
    <details class="mt-2">
      <summary style="font-size:12px; color:#6b7280; cursor:pointer;">Ver ubicación en mapa</summary>
      <iframe style="width:100%; height:220px; border:0; border-radius:8px; margin-top:8px;"
        src="https://www.openstreetmap.org/export/embed.html?bbox=<?= $r['longitud']-0.004 ?>,<?= $r['latitud']-0.003 ?>,<?= $r['longitud']+0.004 ?>,<?= $r['latitud']+0.003 ?>&marker=<?= $r['latitud'] ?>,<?= $r['longitud'] ?>" loading="lazy"></iframe>
    </details>
  </div>
<?php endforeach; ?>

<div class="modal fade" id="modalNuevoReporte" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="reporte_crear.php" id="formReporte">
        <div class="modal-header"><h5 class="modal-title">Nuevo reporte ciudadano</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-2"><label class="form-label">Categoría</label>
            <select name="categoria" class="form-select" required>
              <?php foreach ($categorias as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control" rows="3" required></textarea></div>
          <div class="mb-2"><label class="form-label">Dirección de referencia</label><input type="text" name="direccion" class="form-control" placeholder="Ej: Av. Ricardo Vicuña 430"></div>
          <div class="row">
            <div class="col-6 mb-2"><label class="form-label">Latitud</label><input type="text" name="latitud" id="latInput" class="form-control" value="-37.4700" required></div>
            <div class="col-6 mb-2"><label class="form-label">Longitud</label><input type="text" name="longitud" id="lngInput" class="form-control" value="-72.3500" required></div>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary mb-2" onclick="usarUbicacion()"><i class="bi bi-crosshair"></i> Usar mi ubicación actual</button>
          <div class="mb-2"><label class="form-label">URL de fotografía (opcional)</label><input type="url" name="imagen_url" class="form-control" placeholder="https://..."></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-dark w-100">Enviar reporte</button></div>
      </form>
    </div>
  </div>
</div>

<script>
function usarUbicacion(){
  if (!navigator.geolocation) { alert('Tu navegador no soporta geolocalización'); return; }
  navigator.geolocation.getCurrentPosition(function(pos){
    document.getElementById('latInput').value = pos.coords.latitude.toFixed(7);
    document.getElementById('lngInput').value = pos.coords.longitude.toFixed(7);
  }, function(){ alert('No se pudo obtener tu ubicación'); });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
