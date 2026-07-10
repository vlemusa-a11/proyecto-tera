<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requerir_login();

$page_title = 'Publicaciones';
$categorias = ['Cultura','Deportes','Seguridad','Obras','Salud','Medio Ambiente'];
$filtro     = $_GET['categoria'] ?? '';

$sql = "SELECT p.*, u.nombre, u.apellido,
          (SELECT COUNT(*) FROM publicacion_likes l WHERE l.publicacion_id = p.id) AS total_likes,
          (SELECT COUNT(*) FROM publicacion_comentarios c WHERE c.publicacion_id = p.id) AS total_comentarios,
          EXISTS(SELECT 1 FROM publicacion_likes l2 WHERE l2.publicacion_id = p.id AND l2.usuario_id = ?) AS ya_reacciono
        FROM publicaciones p JOIN usuarios u ON u.id = p.autor_id";
$params = [$_SESSION['usuario_id']];
if ($filtro && in_array($filtro, $categorias, true)) {
    $sql .= " WHERE p.categoria = ?";
    $params[] = $filtro;
}
$sql .= " ORDER BY p.fecha DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$publicaciones = $stmt->fetchAll();

require __DIR__ . '/includes/layout_top.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Publicaciones Municipales</h1>
    <div class="page-subtitle">Noticias, eventos y comunicados oficiales</div>
  </div>
  <?php if (es_admin()): ?>
    <button class="btn-dark-app" data-bs-toggle="modal" data-bs-target="#modalNuevaPub"><i class="bi bi-plus-lg me-1"></i>Nueva publicación</button>
  <?php endif; ?>
</div>

<div class="filter-pills">
  <a href="publicaciones.php" class="<?= $filtro === '' ? 'active' : '' ?>">Todos</a>
  <?php foreach ($categorias as $c): ?>
    <a href="publicaciones.php?categoria=<?= urlencode($c) ?>" class="<?= $filtro === $c ? 'active' : '' ?>"><?= htmlspecialchars($c) ?></a>
  <?php endforeach; ?>
</div>

<?php if (!$publicaciones): ?>
  <div class="card-app p-4 text-center text-muted">Aún no hay publicaciones en esta categoría.</div>
<?php endif; ?>

<?php foreach ($publicaciones as $pub): ?>
  <div class="card-app overflow-hidden">
    <?php if ($pub['imagen_url']): ?>
      <img src="<?= htmlspecialchars($pub['imagen_url']) ?>" style="width:100%; max-height:320px; object-fit:cover;">
    <?php endif; ?>
    <div class="p-3">
      <span class="cat-badge cat-<?= slug_clase($pub['categoria']) ?>"><?= htmlspecialchars($pub['categoria']) ?></span>
      <h5 class="mt-2 mb-1"><?= htmlspecialchars($pub['titulo']) ?></h5>
      <div class="text-muted mb-2" style="font-size:12.5px;">
        <i class="bi bi-calendar3"></i> <?= date('d/m/Y', strtotime($pub['fecha'])) ?>
        <?php if ($pub['lugar']): ?> &nbsp;<i class="bi bi-geo-alt"></i> <?= htmlspecialchars($pub['lugar']) ?><?php endif; ?>
        &nbsp;· publicado por <?= htmlspecialchars($pub['nombre'] . ' ' . $pub['apellido']) ?>
      </div>
      <p style="font-size:14px; color:#374151;"><?= nl2br(htmlspecialchars($pub['contenido'])) ?></p>

      <div class="d-flex gap-3 align-items-center border-top pt-2 mt-2">
        <form method="POST" action="publicacion_reaccionar.php" class="m-0">
          <input type="hidden" name="publicacion_id" value="<?= $pub['id'] ?>">
          <button type="submit" class="btn btn-sm btn-light border-0" style="font-size:13px;">
            <i class="bi <?= $pub['ya_reacciono'] ? 'bi-hand-thumbs-up-fill text-primary' : 'bi-hand-thumbs-up' ?>"></i>
            <?= (int) $pub['total_likes'] ?>
          </button>
        </form>
        <span style="font-size:13px; color:#6b7280;"><i class="bi bi-chat"></i> <?= (int) $pub['total_comentarios'] ?></span>
      </div>

      <!-- Comentarios -->
      <div class="mt-2">
        <?php
        $cstmt = $pdo->prepare("SELECT c.*, u.nombre, u.apellido FROM publicacion_comentarios c JOIN usuarios u ON u.id = c.usuario_id WHERE c.publicacion_id = ? ORDER BY c.fecha ASC LIMIT 5");
        $cstmt->execute([$pub['id']]);
        foreach ($cstmt->fetchAll() as $com): ?>
          <div style="font-size:13px; margin-bottom:4px;">
            <strong><?= htmlspecialchars($com['nombre']) ?>:</strong> <?= htmlspecialchars($com['comentario']) ?>
          </div>
        <?php endforeach; ?>
        <form method="POST" action="publicacion_comentar.php" class="d-flex gap-2 mt-2">
          <input type="hidden" name="publicacion_id" value="<?= $pub['id'] ?>">
          <input type="text" name="comentario" class="form-control form-control-sm" placeholder="Escribe un comentario..." required maxlength="500">
          <button type="submit" class="btn btn-sm btn-dark">Enviar</button>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php if (es_admin()): ?>
<div class="modal fade" id="modalNuevaPub" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="publicacion_crear.php">
        <div class="modal-header"><h5 class="modal-title">Nueva publicación</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-2"><label class="form-label">Título</label><input type="text" name="titulo" class="form-control" required></div>
          <div class="mb-2"><label class="form-label">Categoría</label>
            <select name="categoria" class="form-select" required>
              <?php foreach ($categorias as $c): ?><option value="<?= $c ?>"><?= $c ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2"><label class="form-label">Contenido</label><textarea name="contenido" class="form-control" rows="3" required></textarea></div>
          <div class="mb-2"><label class="form-label">Lugar (opcional)</label><input type="text" name="lugar" class="form-control"></div>
          <div class="mb-2"><label class="form-label">URL de imagen (opcional)</label><input type="url" name="imagen_url" class="form-control" placeholder="https://..."></div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-dark w-100">Publicar</button></div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
