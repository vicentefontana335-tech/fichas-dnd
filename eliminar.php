<?php
require 'config.php';
$usuario = exigir_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT))) {
    db()->prepare('DELETE FROM personajes WHERE id = ? AND usuario_id = ?')->execute([$id, $usuario['id']]);
}
header('Location: index.php');
