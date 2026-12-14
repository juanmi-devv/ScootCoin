<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

header('Content-Type: text/plain; charset=utf-8');
echo 'datos recibidos correctamente';