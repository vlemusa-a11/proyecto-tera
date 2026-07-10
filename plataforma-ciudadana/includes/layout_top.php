<?php
$conteo_reportes = 0;
$conteo_votaciones = 0;
$conteo_publicaciones = 0;
try {
    $conteo_reportes      = (int) $pdo->query("SELECT COUNT(*) c FROM reportes WHERE estado != 'Resuelto'")->fetch()['c'];
    $conteo_votaciones    = (int) $pdo->query("SELECT COUNT(*) c FROM votaciones WHERE fecha_cierre >= CURDATE()")->fetch()['c'];
    $conteo_publicaciones = (int) $pdo->query("SELECT COUNT(*) c FROM publicaciones WHERE MONTH(fecha) = MONTH(CURDATE())")->fetch()['c'];
} catch (PDOException $e) { /* tablas aún no creadas */ }

$ruta_actual = basename($_SERVER['PHP_SELF']);
$iniciales   = strtoupper(mb_substr($_SESSION['usuario_nombre'], 0, 1) . mb_substr(strrchr($_SESSION['usuario_nombre'], ' ') ?: '', 1, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Municipalidad Los Ángeles · <?= htmlspecialchars($page_title ?? '') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="assets/app.css">
</head>
<body>

<div class="app-shell">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="icon-badge"><i class="bi bi-shield-fill"></i></div>
      <div>
        <div class="name">MUNICIPALIDAD</div>
        <div class="sub">Los Ángeles · Biobío</div>
      </div>
    </div>
    <div class="sidebar-tag">PLATAFORMA CIUDADANA<br>SMART CITY 2026</div>

    <div class="sidebar-section">MÓDULOS</div>
    <nav class="sidebar-nav">
      <a href="publicaciones.php" class="<?= $ruta_actual === 'publicaciones.php' ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-text"></i> Publicaciones
        <?php if ($conteo_publicaciones): ?><span class="count"><?= $conteo_publicaciones ?></span><?php endif; ?>
      </a>
      <a href="reportes.php" class="<?= $ruta_actual === 'reportes.php' ? 'active' : '' ?>">
        <i class="bi bi-geo-alt"></i> Reportes
        <?php if ($conteo_reportes): ?><span class="count"><?= $conteo_reportes ?></span><?php endif; ?>
      </a>
      <a href="votaciones.php" class="<?= $ruta_actual === 'votaciones.php' ? 'active' : '' ?>">
        <i class="bi bi-check2-square"></i> Votaciones
        <?php if ($conteo_votaciones): ?><span class="count"><?= $conteo_votaciones ?></span><?php endif; ?>
      </a>
      <a href="directorio.php" class="<?= $ruta_actual === 'directorio.php' ? 'active' : '' ?>">
        <i class="bi bi-shop"></i> Directorio
      </a>
    </nav>

    <?php if (es_admin()): ?>
    <div class="sidebar-section">ADMINISTRACIÓN</div>
    <nav class="sidebar-nav">
      <a href="dashboard.php" class="<?= $ruta_actual === 'dashboard.php' ? 'active' : '' ?>">
        <i class="bi bi-grid-1x2"></i> Dashboard <span class="badge-admin">Admin</span>
      </a>
    </nav>
    <?php endif; ?>

    <div class="sidebar-user">
      <div class="avatar"><?= htmlspecialchars($iniciales) ?></div>
      <div>
        <div class="uname"><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></div>
        <div class="urole"><?= es_admin() ? 'Administrador Municipal' : 'Ciudadano registrado' ?></div>
      </div>
    </div>
  </aside>

  <main class="main-area">
    <div class="topbar">
      <div class="breadcrumb">Municipalidad Los Ángeles <i class="bi bi-chevron-right"></i> <strong><?= htmlspecialchars($page_title ?? '') ?></strong></div>
      <div class="topbar-actions">
        <i class="bi bi-bell"></i>
        <span class="status-pill"><i class="bi bi-circle-fill"></i> Ciudadano registrado</span>
        <a href="logout.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-right"></i></a>
      </div>
    </div>
    <div class="content-area">
