<?php
require 'config.php';
if (usuario_actual()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $stmt = db()->prepare('SELECT id, nombre, email, password_hash FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    if ($usuario && password_verify($_POST['password'] ?? '', $usuario['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = ['id' => (int) $usuario['id'], 'nombre' => $usuario['nombre'], 'email' => $usuario['email']];
        header('Location: index.php'); exit;
    }
    $error = 'Correo o contrasena incorrectos.';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Iniciar sesi&oacute;n</title><link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="mejoras.css"></head>
<body class="acceso"><main class="panel-acceso"><p class="eyebrow">DUNGEONS &amp; DRAGONS</p><h1>Bienvenido de vuelta</h1><p class="muted">Tus personajes te estaban esperando.</p><?php if ($error): ?><p class="mensaje-error"><?= htmlspecialchars($error) ?></p><?php endif; ?><form method="post" class="form-acceso"><label>Correo electr&oacute;nico<input type="email" name="email" required></label><label>Contrasena<input type="password" name="password" required></label><button class="boton" type="submit">Iniciar sesi&oacute;n</button></form><p class="pie-acceso">&iquest;Sin cuenta? <a href="registro.php">Reg&iacute;strate</a></p></main></body></html>
