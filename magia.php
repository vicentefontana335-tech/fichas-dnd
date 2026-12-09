<?php
require 'config.php';
$usuario = exigir_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT habilidad_conjuro, cd_salvacion_conjuro, bonificador_ataque_conjuro, conjuros FROM personajes WHERE id = ? AND usuario_id = ?');
$stmt->execute([$id, $usuario['id']]);
$personaje = $stmt->fetch();
if (!$personaje) {
    http_response_code(404);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($personaje, JSON_UNESCAPED_UNICODE);
