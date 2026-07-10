<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre    = limpiar($_POST['nombre'] ?? '');
$apellido  = limpiar($_POST['apellido'] ?? '');
$rut       = limpiar($_POST['rut'] ?? '');
$email     = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password  = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';
$terminos  = isset($_POST['terminos']);

// --- Validaciones ---
if (!$nombre || !$apellido || !$rut || !$email || !$password || !$password2) {
    header('Location: index.php?tab=register&error=campos');
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?tab=register&error=campos');
    exit;
}
if (!validar_rut($rut)) {
    header('Location: index.php?tab=register&error=rut_invalido');
    exit;
}
if (strlen($password) < 8) {
    header('Location: index.php?tab=register&error=pw_corta');
    exit;
}
if ($password !== $password2) {
    header('Location: index.php?tab=register&error=pw_no_coincide');
    exit;
}
if (!$terminos) {
    header('Location: index.php?tab=register&error=terminos');
    exit;
}

try {
    // Verificar duplicados
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        header('Location: index.php?tab=register&error=email_existe');
        exit;
    }

    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE rut = ? LIMIT 1');
    $stmt->execute([$rut]);
    if ($stmt->fetch()) {
        header('Location: index.php?tab=register&error=rut_existe');
        exit;
    }

    // Crear usuario
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO usuarios (nombre, apellido, rut, email, password_hash, rol)
         VALUES (?, ?, ?, ?, ?, "ciudadano")'
    );
    $stmt->execute([$nombre, $apellido, $rut, $email, $hash]);

    header('Location: index.php?ok=registro');
    exit;

} catch (PDOException $e) {
    header('Location: index.php?tab=register&error=servidor');
    exit;
}
