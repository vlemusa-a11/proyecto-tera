<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_login();

$page_title = 'Votaciones';

$votaciones = $pdo->query("SELECT * FROM votaciones ORDER BY fecha_cierre DESC")->fetchAll();
$vid = (int) ($_GET['id'] ?? ($votaciones[0]['id'] ?? 0));

$actual = null;
foreach ($votaciones as $v) { if ((int) $v['id'] === $vid) { $actual = $v; break; } }

$opciones = []; $ya_voto = false; $total_votos = 0;
if ($actual) {
    $stmt = $pdo->prepare("SELECT o.*, (SELECT COUNT(*) FROM votos vo WHERE vo.opcion_id = o.id) AS votos
                            FROM votacion_opciones o WHERE o.votacion_id = ?");
    $stmt->execute([$actual['id']]);
    $opciones = $stmt->fetchAll();
    $total_votos = array_sum(array_column($opciones, 'votos'));

    $chk = $pdo->prepare("SELECT id FROM votos WHERE votacion_id = ? AND usuario_id = ?");
    $chk->execute([$actual['id'], $_SESSION['usuario_id']]);
    $ya_voto = (bool) $chk->fetch();
}

require __DIR__ . '/includes/layout_top.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Votaciones y Consultas Ciudadanas</h1>
    <div class="page-subtitle">Tu voto transforma la comuna · <?= count($votaciones) ?> consultas</div>
  </div>
  <?php if (es_admin()): ?>
    <button class="btn-dark-app" data-bs-toggle="modal" data-bs-target="#modalNuevaVotacion"><i class="bi bi-plus-lg me-1"></i>Nueva consulta</button>
  <?php endif; ?>
</div>

<div class="row g-3">
  <div class="col-md-4">
    <?php foreach ($votaciones as $v):
      $cerrada = strtotime($v['fecha_cierre']) < strtotime('today');
      $dias = max(0, (int) floor((strtotime($v['fecha_cierre']) - strtotime('today')) / 86400)); ?>
      <a href="votaciones.php?id=<?= $v['id'] ?>" class="card-app p-3 d-block <?= $vid === (int)$v['id'] ? 'border-dark' : '' ?>" style="text-decoration:none; color:inherit;">
        <span class="cat-badge" style="background:#0f172a;"><?= $cerrada ? 'Cerrada' : htmlspecialchars($v['categoria']) ?></span>
        <div class="fw-semibold mt-2" style="font-size:14px;"><?= htmlspecialchars($v['titulo']) ?></div>
        <div class="text-muted mt-1" style="font-size:12px;"><i class="bi bi-people"></i> participantes · <i class="bi bi-calendar3"></i> <?= $cerrada ? 'Finalizada' : $dias . ' días' ?></div>
      </a>
    <?php endforeach; ?>
    <?php if (!$votaciones): ?><div class="card-app p-4 text-center text-muted">No hay consultas creadas.</div><?php endif; ?>
  </div>

  <div class="col-md-8">
    <?php if ($actual): ?>
      <div class="card-app p-4">
        <span class="cat-badge" style="background:#0f172a;"><?= htmlspecialchars($actual['categoria']) ?></span>
        <span class="text-muted ms-2" style="font-size:12px;"><i class="bi bi-calendar3"></i> Cierra el <?= date('d/m/Y', strtotime($actual['fecha_cierre'])) ?></span>
        <h4 class="mt-2"><?= htmlspecialchars($actual['titulo']) ?></h4>
        <p class="text-muted" style="font-size:13.5px;"><?= nl2br(htmlspecialchars($actual['descripcion'])) ?></p>
        <div class="text-muted mb-3" style="font-size:12.5px;"><i class="bi bi-people"></i> <?= $total_votos ?> participantes · Resultados en tiempo real</div>

        <?php if ($ya_voto || strtotime($actual['fecha_cierre']) < strtotime('today')): ?>
          <div class="fw-semibold mb-2" style="font-size:13px;">RESULTADOS</div>
          <?php foreach ($opciones as $o): $pct = $total_votos ? round($o['votos'] / $total_votos * 100) : 0; ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between" style="font-size:13.5px;">
                <span><?= htmlspecialchars($o['texto_opcion']) ?></span><strong><?= $pct ?>% (<?= $o['votos'] ?>)</strong>
              </div>
              <div class="progress" style="height:8px; border-radius:6px;">
                <div class="progress-bar bg-dark" style="width:<?= $pct ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
          <?php if ($ya_voto): ?><div class="text-success" style="font-size:13px;"><i class="bi bi-check-circle-fill"></i> Ya registraste tu voto en esta consulta.</div><?php endif; ?>
        <?php else: ?>
          <form method="POST" action="votacion_votar.php">
            <input type="hidden" name="votacion_id" value="<?= $actual['id'] ?>">
            <div class="fw-semibold mb-2" style="font-size:13px;">SELECCIONA UNA OPCIÓN</div>
            <?php foreach ($opciones as $o): ?>
              <label class="d-flex align-items-center gap-2 border rounded p-2 mb-2" style="cursor:pointer; font-size:13.5px;">
                <input type="radio" name="opcion_id" value="<?= $o['id'] ?>" required> <?= htmlspecialchars($o['texto_opcion']) ?>
              </label>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-dark w-100 mt-2">Votar</button>
          </form>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="card-app p-4 text-center text-muted">Selecciona una consulta para ver el detalle.</div>
    <?php endif; ?>
  </div>
</div>

<?php if (es_admin()): ?>
<div class="modal fade" id="modalNuevaVotacion" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="votacion_crear.php">
        <div class="modal-header"><h5 class="modal-title">Nueva consulta ciudadana</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-2"><label class="form-label">Título</label><input type="text" name="titulo" class="form-control" required></div>
          <div class="mb-2"><label class="form-label">Categoría</label><input type="text" name="categoria" class="form-control" placeholder="Ej: Infraestructura" required></div>
          <div class="mb-2"><label class="form-label">Descripción</label><textarea name="descripcion" class="form-control" rows="2" required></textarea></div>
          <div class="mb-2"><label class="form-label">Fecha de cierre</label><input type="date" name="fecha_cierre" class="form-control" required></div>
          <div class="mb-2"><label class="form-label">Opciones (una por línea, mínimo 2)</label>
            <textarea name="opciones" class="form-control" rows="4" placeholder="Sector Centro&#10;Sector La Serena&#10;Villa Alegre" required></textarea>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-dark w-100">Crear consulta</button></div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
