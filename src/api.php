<?php
declare(strict_types=1);

// 1) Cabeceras JSON
header('Content-Type: application/json; charset=utf-8');

// Funciones de respuesta JSON
function responder_json_exito(mixed $data = [], int $status = 200): void {
  http_response_code($status);
  echo json_encode(['ok' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
  exit;
}
function responder_json_error(string $error, int $status = 400): void {
  http_response_code($status);
  echo json_encode(['ok' => false, 'error' => $error], JSON_UNESCAPED_UNICODE);
  exit;
}

// 2) Archivo de datos
$file = __DIR__ . '/data.json';
if (!file_exists($file)) {
  file_put_contents($file, json_encode([]));
}
$lista = json_decode(file_get_contents($file), true);
if (!is_array($lista)) $lista = [];

// 3) Método y acción
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? $_POST['action'] ?? 'list';

// 4) Acción list
if ($method === 'GET' && $action === 'list') {
  responder_json_exito($lista);
}

// 5) Acción create
if ($method === 'POST' && $action === 'create') {
  $body = json_decode(file_get_contents('php://input'), true) ?? [];
  $nombre = trim($body['nombre'] ?? '');
  $email = trim($body['email'] ?? '');

  if ($nombre === '' || $email === '') {
    responder_json_error('Los campos "nombre" y "email" son obligatorios.', 422);
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    responder_json_error('El campo "email" no tiene un formato válido.', 422);
  }

  // Verificar duplicado (ignorando mayúsculas)
  foreach ($lista as $usuario) {
    if (strcasecmp($usuario['email'], $email) === 0) {
      responder_json_error('El email ya existe (duplicado).', 409);
    }
  }

  $lista[] = ['nombre' => $nombre, 'email' => $email];
  file_put_contents($file, json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
  responder_json_exito($lista, 201);
}

// 6) Acción update (editar)
if ($method === 'POST' && $action === 'update') {
  $body = json_decode(file_get_contents('php://input'), true) ?? [];
  $index = $body['index'] ?? null;
  $nombre = trim($body['nombre'] ?? '');
  $email = trim($body['email'] ?? '');

  if ($index === null) responder_json_error('Falta el parámetro "index".', 422);
  $index = (int) $index;

  if (!isset($lista[$index])) responder_json_error('El índice no existe.', 404);
  if ($nombre === '' || $email === '') responder_json_error('Los campos son obligatorios.', 422);
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) responder_json_error('Email no válido.', 422);

  // Verificar duplicado en otros usuarios
  foreach ($lista as $i => $usuario) {
    if ($i !== $index && strcasecmp($usuario['email'], $email) === 0) {
      responder_json_error('El email ya existe (duplicado).', 409);
    }
  }

  $lista[$index] = ['nombre' => $nombre, 'email' => $email];
  file_put_contents($file, json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
  responder_json_exito($lista);
}

// 7) Acción delete
if (($method === 'POST' || $method === 'DELETE') && $action === 'delete') {
  $body = json_decode(file_get_contents('php://input'), true) ?? [];
  $index = $body['index'] ?? $_POST['index'] ?? null;
  if ($index === null) responder_json_error('Falta el parámetro "index".', 422);
  $index = (int) $index;

  if (!isset($lista[$index])) responder_json_error('El índice no existe.', 404);
  unset($lista[$index]);
  $lista = array_values($lista);
  file_put_contents($file, json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
  responder_json_exito($lista);
}

// 8) Acción desconocida
responder_json_error('Acción no soportada. Use list | create | delete | update', 400);
