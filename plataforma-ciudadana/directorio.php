<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_login();

$page_title = 'Directorio de Emprendedores';
$rubros = $pdo->query("SELECT DISTINCT rubro FROM emprendedores ORDER BY rubro")->fetchAll(PDO::FETCH_COLUMN);

$buscar = trim($_GET['q'] ?? '');
$rubro  = $_GET['rubro'] ?? '';

$sql = "SELECT * FROM emprendedores WHERE 1=1";
$params = [];
if ($buscar) {
    $sql .= " AND (nombre_negocio LIKE ? OR propietario LIKE ? OR rubro LIKE ?)";
    $like = "%$buscar%";
    $params = [$like, $like, $like];
}
if ($rubro) { $sql .= " AND rubro = ?"; $params[] = $rubro; }
$sql .= " ORDER BY nombre_negocio ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$emprendedores = $stmt->fetchAll();

require __DIR__ . '/includes/layout_top.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Directorio de Emprendedores</h1>
    <div class="page-subtitle"><?= count($emprendedores) ?> resultados</div>
  </div>
  <?php if (es_admin()): ?>
    <button class="btn-dark-app" data-bs-toggle="modal" data-bs-target="#modalNuevoEmprendedor"><i class="bi bi-plus-lg me-1"></i>Nuevo emprendedor</button>
  <?php endif; ?>
</div>

<form method="GET" class="mb-3">
  <input type="text" name="q" class="form-control" placeholder="Buscar por nombre, rubro o propietario..." value="<?= htmlspecialchars($buscar) ?>">
</form>

<div class="filter-pills">
  <a href="directorio.php" class="<?= !$rubro ? 'active' : '' ?>">Todos</a>
  <?php foreach ($rubros as $r): ?>
    <a href="directorio.php?rubro=<?= urlencode($r) ?>" class="<?= $rubro === $r ? 'active' : '' ?>"><?= htmlspecialchars($r) ?></a>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <?php foreach ($emprendedores as $e): ?>
    <div class="col-md-4">
      <div class="card-app p-3 h-100">
        <div class="d-flex gap-2 align-items-start">
          <div class="avatar" style="width:38px;height:38px;border-radius:9px;background:#0f172a;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;">
            <?= htmlspecialchars(mb_substr($e['nombre_negocio'],0,1) . mb_substr(strrchr($e['nombre_negocio'],' ')?:'',1,1)) ?>
          </div>
          <div>
            <div class="fw-semibold" style="font-size:14px;"><?= htmlspecialchars($e['nombre_negocio']) ?></div>
            <div class="text-muted" style="font-size:12px;"><?= htmlspecialchars($e['propietario']) ?></div>
          </div>
        </div>
        <span class="cat-badge mt-2" style="background:#0f172a; width:fit-content;"><?= htmlspecialchars($e['rubro']) ?></span>
        <p class="mt-2 mb-1" style="font-size:12.5px; color:#4b5563;"><?= htmlspecialchars(mb_strimwidth($e['descripcion'] ?? '', 0, 110, '...')) ?></p>
        <div style="font-size:12px; color:#6b7280;">
          <?php if ($e['sector']): ?><div><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($e['sector']) ?></div><?php endif; ?>
          <?php if ($e['horario']): ?><div><i class="bi bi-clock"></i> <?= htmlspecialchars($e['horario']) ?></div><?php endif; ?>
          <?php if ($e['telefono']): ?><div><i class="bi bi-telephone"></i> <?= htmlspecialchars($e['telefono']) ?></div><?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (!$emprendedores): ?><div class="card-app p-4 text-center text-muted">No se encontraron emprendedores.</div><?php endif; ?>
</div>

<?php if (es_admin()): ?>
<div class="modal fade" id="modalNuevoEmprendedor" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="directorio_crear.php">
        <div class="modal-header"><h5 class="modal-title">Nuevo emprendedor</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="row">
            <div class="col-6 mb-2"><label class="form-label">Nombre del negocio</label><input type="text" name="nombre_negocio" class="form-control" required></div>
            <div class="col-6 mb-2"><label class="form-label">Propietario</label><input type="text" name="propietario" class="form-control" required></div>
          </div>
          <div class="mb-2"><label class="form-label">Rubro</label><input type="text" name="rubro" class="form-control" placeholder="Ej: Gastronomía" required></div>
          <div class="mb-2"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control" rows="2"></textarea></div>
          <div class="row">
            <div class="col-6 mb-2"><label class="form-label">Sector</label><input type="text" name="sector" class="form-control"></div>
            <div class="col-6 mb-2"><label class="form-label">Horario</label><input type="text" name="horario" class="form-control" placeholder="Lun-Sáb 10:00-18:30"></div>
          </div>
          <div class="row">
            <div class="col-6 mb-2"><label class="form-label">Teléfono</label><input type="text" name="telefono" class="form-control"></div>
            <div class="col-6 mb-2"><label class="form-label">Correo</label><input type="email" name="correo" class="form-control"></div>
          </div>
          <div class="mb-2"><label class="form-label">Dirección</label><input type="text" name="direccion" class="form-control"></div>
          <div class="mb-2"><label class="form-label">Redes sociales</label><input type="text" name="redes_sociales" class="form-control" placeholder="@negocio"></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-dark w-100">Guardar</button></div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
