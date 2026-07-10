<?php
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error       = $_GET['error'] ?? '';
$ok          = $_GET['ok'] ?? '';
$activeTab   = ($_GET['tab'] ?? 'login') === 'register' ? 'register' : 'login';

$mensajes_error = [
    'credenciales'   => 'Correo o contraseña incorrectos.',
    'bloqueado'      => 'Tu cuenta ha sido bloqueada por intentos fallidos. Contacta al municipio.',
    'campos'         => 'Debes completar todos los campos.',
    'email_existe'   => 'Ya existe una cuenta registrada con ese correo.',
    'rut_existe'     => 'Ya existe una cuenta registrada con ese RUT.',
    'rut_invalido'   => 'El RUT ingresado no es válido.',
    'pw_no_coincide' => 'Las contraseñas no coinciden.',
    'pw_corta'       => 'La contraseña debe tener al menos 8 caracteres.',
    'terminos'       => 'Debes aceptar los términos de uso para continuar.',
    'servidor'       => 'Ocurrió un error inesperado. Intenta nuevamente.',
];
$mensaje_error = $mensajes_error[$error] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Municipalidad Los Ángeles · Acceso Ciudadano</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="assets/auth.css">
</head>
<body>

<div class="auth-shell">
  <!-- LEFT BRAND PANEL -->
  <div class="brand-panel">
    <div>
      <div class="brand-logo">
        <div class="icon-badge"><i class="bi bi-shield-fill"></i></div>
        <div>
          <div class="name">MUNICIPALIDAD</div>
          <div class="sub">Los Ángeles · Biobío</div>
        </div>
      </div>
      <div class="platform-tag">Plataforma Ciudadana</div>
      <div class="platform-title">Smart City 2026</div>
      <p class="brand-desc">Infórmate, opina y participa en las decisiones de tu comuna desde un solo lugar.</p>
      <ul class="feature-list">
        <li><i class="bi bi-megaphone-fill"></i> Publicaciones y noticias municipales</li>
        <li><i class="bi bi-geo-alt-fill"></i> Reportes ciudadanos geolocalizados</li>
        <li><i class="bi bi-bar-chart-fill"></i> Votaciones y consultas comunales</li>
        <li><i class="bi bi-shop"></i> Directorio de emprendedores locales</li>
      </ul>
    </div>
    <div class="brand-footer">© 2026 Municipalidad de Los Ángeles · Todos los derechos reservados</div>
  </div>

  <!-- RIGHT FORM PANEL -->
  <div class="form-panel">
    <div class="tab-toggle">
      <button id="tabLoginBtn" class="<?= $activeTab === 'login' ? 'active' : '' ?>" onclick="switchTab('login')">Iniciar sesión</button>
      <button id="tabRegisterBtn" class="<?= $activeTab === 'register' ? 'active' : '' ?>" onclick="switchTab('register')">Crear cuenta</button>
    </div>

    <?php if ($mensaje_error): ?>
      <div class="alert alert-danger py-2 px-3" style="font-size:13.5px;"><i class="bi bi-exclamation-triangle-fill me-1"></i><?= htmlspecialchars($mensaje_error) ?></div>
    <?php endif; ?>
    <?php if ($ok === 'registro'): ?>
      <div class="alert alert-success py-2 px-3" style="font-size:13.5px;"><i class="bi bi-check-circle-fill me-1"></i>Cuenta creada correctamente. Ya puedes iniciar sesión.</div>
    <?php endif; ?>

    <!-- LOGIN -->
    <div id="loginPane" class="form-pane <?= $activeTab === 'login' ? 'active' : '' ?>">
      <div class="form-title">Bienvenido de nuevo</div>
      <div class="form-subtitle">Ingresa tus datos para acceder a tu cuenta ciudadana.</div>

      <form action="login.php" method="POST" novalidate>
        <div class="mb-3">
          <label class="form-label">Correo electrónico</label>
          <div class="input-icon-wrap">
            <i class="bi bi-envelope"></i>
            <input type="email" class="form-control" name="email" placeholder="nombre@correo.com" required>
          </div>
        </div>
        <div class="mb-2">
          <label class="form-label">Contraseña</label>
          <div class="input-icon-wrap">
            <i class="bi bi-lock"></i>
            <input type="password" class="form-control" id="loginPassword" name="password" placeholder="••••••••" required minlength="6">
            <button type="button" class="toggle-pw" onclick="togglePw('loginPassword', this)"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <div class="form-row-between mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="recordarme" id="rememberMe">
            <label class="form-check-label" for="rememberMe" style="font-size:13px; color:#4b5563;">Recordarme</label>
          </div>
          <a href="#" class="link-purple">¿Olvidaste tu contraseña?</a>
        </div>
        <button type="submit" class="btn btn-primary-dark w-100">Iniciar sesión</button>
      </form>

      <div class="text-center mt-4" style="font-size:13.5px; color:#6b7280;">
        ¿No tienes cuenta? <a href="#" class="link-purple" onclick="switchTab('register')">Regístrate aquí</a>
      </div>
    </div>

    <!-- REGISTER -->
    <div id="registerPane" class="form-pane <?= $activeTab === 'register' ? 'active' : '' ?>">
      <div class="form-title">Crea tu cuenta ciudadana</div>
      <div class="form-subtitle">Regístrate para reportar, votar y participar en tu comuna.</div>

      <form action="register.php" method="POST" novalidate>
        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" placeholder="Tomás" required>
          </div>
          <div class="col-6 mb-3">
            <label class="form-label">Apellido</label>
            <input type="text" class="form-control" name="apellido" placeholder="Cartagena" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">RUT</label>
          <input type="text" class="form-control" name="rut" placeholder="12.345.678-9" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Correo electrónico</label>
          <div class="input-icon-wrap">
            <i class="bi bi-envelope"></i>
            <input type="email" class="form-control" name="email" placeholder="nombre@correo.com" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <div class="input-icon-wrap">
            <i class="bi bi-lock"></i>
            <input type="password" class="form-control" id="regPassword" name="password" placeholder="Mínimo 8 caracteres" required minlength="8">
            <button type="button" class="toggle-pw" onclick="togglePw('regPassword', this)"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirmar contraseña</label>
          <div class="input-icon-wrap">
            <i class="bi bi-lock"></i>
            <input type="password" class="form-control" id="regPassword2" name="password2" placeholder="Repite tu contraseña" required minlength="8">
            <button type="button" class="toggle-pw" onclick="togglePw('regPassword2', this)"><i class="bi bi-eye"></i></button>
          </div>
        </div>
        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" name="terminos" id="terms" required>
          <label class="form-check-label" for="terms" style="font-size:12.5px; color:#4b5563;">
            Acepto los <a href="#" class="link-purple">términos de uso</a> y la <a href="#" class="link-purple">política de privacidad</a>
          </label>
        </div>
        <button type="submit" class="btn btn-primary-dark w-100">Crear cuenta</button>
      </form>

      <div class="text-center mt-4" style="font-size:13.5px; color:#6b7280;">
        ¿Ya tienes cuenta? <a href="#" class="link-purple" onclick="switchTab('login')">Inicia sesión</a>
      </div>
    </div>
  </div>
</div>

<script src="assets/auth.js"></script>
</body>
</html>
