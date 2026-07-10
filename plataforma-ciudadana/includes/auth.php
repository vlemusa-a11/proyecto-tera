<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requerir_login(): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: index.php');
        exit;
    }
}

function requerir_admin(): void
{
    requerir_login();
    if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
        header('Location: publicaciones.php');
        exit;
    }
}

function es_admin(): bool
{
    return ($_SESSION['usuario_rol'] ?? '') === 'admin';
}

function slug_clase(string $texto): string
{
    $sinTildes = strtr($texto, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','Á'=>'A','É'=>'E','Í'=>'I','Ó'=>'O','Ú'=>'U']);
    return str_replace(' ', '-', $sinTildes);
}

function limpiar(string $valor): string
{
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

function validar_rut(string $rut): bool
{
    $rut = preg_replace('/[^0-9kK]/', '', $rut);
    if (strlen($rut) < 2) return false;

    $dv     = strtoupper(substr($rut, -1));
    $numero = substr($rut, 0, -1);

    if (!ctype_digit($numero)) return false;

    $suma   = 0;
    $factor = 2;
    for ($i = strlen($numero) - 1; $i >= 0; $i--) {
        $suma += (int) $numero[$i] * $factor;
        $factor = ($factor === 7) ? 2 : $factor + 1;
    }

    $resto     = 11 - ($suma % 11);
    $dv_calc = match ($resto) {
        11 => '0',
        10 => 'K',
        default => (string) $resto,
    };

    return $dv === $dv_calc;
}
