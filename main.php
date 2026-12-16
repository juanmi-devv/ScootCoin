<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Método no permitido.";
    exit;
}

$nombre           = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$usuario          = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$email            = isset($_POST['email']) ? trim($_POST['email']) : '';
$pass             = isset($_POST['password']) ? $_POST['password'] : '';
$fechaNacimiento  = isset($_POST['fecha_nacimiento']) ? trim($_POST['fecha_nacimiento']) : '';
$telefono         = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
$codigoPostal     = isset($_POST['codigo_postal']) ? trim($_POST['codigo_postal']) : '';
$modalidad        = isset($_POST['modalidad']) ? trim($_POST['modalidad']) : '';
$alturaCm         = isset($_POST['altura_cm']) ? trim($_POST['altura_cm']) : '';
$nivel            = isset($_POST['nivel']) ? trim($_POST['nivel']) : '';
$setupActual      = isset($_POST['setup_actual']) ? trim($_POST['setup_actual']) : '';
$novedadesDrops   = isset($_POST['novedades_drops']) ? 'si' : 'no';
$aceptaPrivacidad = isset($_POST['acepta_privacidad']);

$errores = [];

if (mb_strlen($nombre, 'UTF-8') < 3) {
    $errores[] = "El nombre y apellidos debe tener al menos 3 caracteres.";
}

if (!preg_match('/^[a-zA-Z0-9._-]{3,20}$/', $usuario)) {
    $errores[] = "El nombre de usuario debe tener entre 3 y 20 caracteres (letras, números, punto, guion o guion bajo).";
}

if ($email === '' || mb_strlen($email, 'UTF-8') > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del correo electrónico no es válido.";
}

if (mb_strlen($pass, 'UTF-8') < 8 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/\d/', $pass)) {
    $errores[] = "La contraseña debe tener al menos 8 caracteres, una letra y un número.";
}

$fecha = DateTime::createFromFormat('Y-m-d', $fechaNacimiento);
if (!$fecha || $fecha->format('Y-m-d') !== $fechaNacimiento || $fechaNacimiento < '1926-01-01' || $fechaNacimiento > '2020-12-31') {
    $errores[] = "La fecha de nacimiento debe estar entre 1926-01-01 y 2020-12-31.";
}

if (!preg_match('/^[6789][0-9]{8}$/', $telefono)) {
    $errores[] = "El teléfono debe ser un número español de 9 dígitos.";
}

if (!preg_match('/^(0[1-9]|[1-4][0-9]|5[0-2])[0-9]{3}$/', $codigoPostal)) {
    $errores[] = "El código postal español no es válido (01000 a 52999).";
}

if (!in_array($modalidad, ['street', 'park', 'hibrido'], true)) {
    $errores[] = "La modalidad seleccionada no es válida.";
}

if (!preg_match('/^\d+$/', $alturaCm) || (int)$alturaCm < 90 || (int)$alturaCm > 230) {
    $errores[] = "La altura debe estar entre 90 y 230 cm.";
}

if (!in_array($nivel, ['iniciacion', 'intermedio', 'avanzado'], true)) {
    $errores[] = "El nivel de experiencia seleccionado no es válido.";
}

if (mb_strlen($setupActual, 'UTF-8') < 10) {
    $errores[] = "Las preferencias de piezas deben tener al menos 10 caracteres.";
}

if (!$aceptaPrivacidad) {
    $errores[] = "Debes aceptar la política de privacidad para crear la cuenta.";
}

if (!empty($errores)) {
    http_response_code(400);
    echo "Error de validación:\n- " . implode("\n- ", $errores);
    exit;
}

echo "datos recibidos correctamente";