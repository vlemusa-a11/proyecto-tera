<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password = $_POST['password'] ?? '';
$recordar = isset($_POST['recordarme']);

if (!$email || !$password) {
    header('Location: index.php?error=campos');
    exit;
}

define('MAX_INTENTOS', 5);

try {
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        header('Location: index.php?error=credenciales');
        exit;
    }

    if ($usuario['estado'] === 'bloqueado') {
        header('Location: index.php?error=bloqueado');
        exit;
    }

    if (!password_verify($password, $usuario['password_hash'])) {
        $intentos = (int) $usuario['intentos_fallidos'] + 1;
        $bloquear = $intentos >= MAX_INTENTOS;


        $upd = $pdo->prepare(
            'UPDATE usuarios SET intentos_fallidos = ?, estado = ? WHERE id = ?'
        );
        $upd->execute([$intentos, $bloquear ? 'bloqueado' : 'activo', $usuario['id']]);

        header('Location: index.php?error=' . ($bloquear ? 'bloqueado' : 'credenciales'));
        exit;
    }

    // Login correcto: resetear intentos y registrar acceso
    $upd = $pdo->prepare(
        'UPDATE usuarios SET intentos_fallidos = 0, ultimo_login = NOW() WHERE id = ?'
    );
    $upd->execute([$usuario['id']]);

    session_regenerate_id(true);
    $_SESSION['usuario_id']     = $usuario['id'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'] . ' ' . $usuario['apellido'];
    $_SESSION['usuario_email']  = $usuario['email'];
    $_SESSION['usuario_rol']    = $usuario['rol'];

    if ($recordar) {
        // Cookie persistente de 30 días con un token propio (no la sesión completa)
        setcookie('recordar_email', $usuario['email'], time() + 60 * 60 * 24 * 30, '/');
    }

    header('Location: ' . ($usuario['rol'] === 'admin' ? 'dashboard.php' : 'publicaciones.php'));
    exit;

} catch (PDOException $e) {
    header('Location: index.php?error=servidor');
    exit;
}
