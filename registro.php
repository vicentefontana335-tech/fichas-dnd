<?php
require 'config.php';
if (usuario_actual()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    if ($nombre === '' || !$email || strlen($password) < 8) {
        $error = 'Completa tu nombre, un correo valido y una contrasena de al menos 8 caracteres.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$nombre, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION['usuario'] = ['id' => (int) db()->lastInsertId(), 'nombre' => $nombre, 'email' => $email];
            header('Location: index.php'); exit;
        } catch (PDOException $e) { $error = 'Ese correo ya tiene una cuenta.'; }
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Crear cuenta</title><link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="mejoras.css"></head>
<body class="acceso"><main class="panel-acceso"><p class="eyebrow">DUNGEONS &amp; DRAGONS</p><h1>Comienza tu aventura</h1><p class="muted">Crea una cuenta para guardar tus personajes.</p><?php if ($error): ?><p class="mensaje-error"><?= htmlspecialchars($error) ?></p><?php endif; ?><form method="post" class="form-acceso"><label>Nombre<input name="nombre" required value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"></label><label>Correo electr&oacute;nico<input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label><label>Contrasena<input type="password" name="password" minlength="8" required></label><button class="boton" type="submit">Crear cuenta</button></form><p class="pie-acceso">&iquest;Ya tienes cuenta? <a href="login.php">Inicia sesi&oacute;n</a></p></main></body></html>
