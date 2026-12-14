<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Método no permitido.";
    exit;
}

$user = isset($_POST['user']) ? trim($_POST['user']) : '';
$pass = isset($_POST['pass']) ? $_POST['pass'] : '';

$errores = [];

// Validar correo: longitud entre 5 y 50, y patrón equivalente a [^@]+@[^@]+\.[a-zA-Z]{2,}
$longitudUser = mb_strlen($user, 'UTF-8');
if ($user === '' || $longitudUser < 5 || $longitudUser > 50) {
    $errores[] = "El correo debe tener entre 5 y 50 caracteres.";
} elseif (!preg_match('/^[^@]+@[^@]+\.[a-zA-Z]{2,}$/u', $user) || !filter_var($user, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del correo no es válido.";
}

// Validar contraseña: longitud mínima de 6 caracteres (igual que pattern=".{6,}")
if (mb_strlen($pass, 'UTF-8') < 6) {
    $errores[] = "La contraseña debe tener al menos 6 caracteres.";
}

if (!empty($errores)) {
    http_response_code(400);
    echo "Error de validación:\n- " . implode("\n- ", $errores);
    exit;
}

echo "datos recibidos correctamente";