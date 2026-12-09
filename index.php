<?php
require 'config.php';
$usuario = exigir_login();
$stmt = db()->prepare('SELECT id, nombre, clase, nivel, especie, puntos_golpe, puntos_golpe_max, imagen FROM personajes WHERE usuario_id = ? ORDER BY actualizado_en DESC');
$stmt->execute([$usuario['id']]);
$personajes = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mis fichas D&D</title>
    <link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="mejoras.css">
</head>
<body>
<main class="contenedor">
    <header class="encabezado">
        <div><p class="eyebrow">DUNGEONS & DRAGONS</p><h1>Mis personajes</h1><p>Las fichas de <?= htmlspecialchars($usuario['nombre']) ?>.</p></div>
        <div class="cabecera-acciones"><a class="enlace-usuario" href="logout.php">Cerrar sesi&oacute;n</a><a class="boton" href="formulario.php">Crear personaje</a></div>
    </header>

    <?php if (!$personajes): ?>
        <section class="vacio"><h2>Aún no hay personajes</h2><p>Crea tu primera ficha para comenzar la aventura.</p><a class="boton" href="formulario.php">Crear ficha</a></section>
    <?php else: ?>
        <section class="tarjetas">
        <?php foreach ($personajes as $p): ?>
            <article class="tarjeta">
                <div class="avatar<?= $p['imagen'] ? ' con-imagen' : '' ?>"><?php if ($p['imagen']): ?><img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>"><?php else: ?><?= htmlspecialchars(strtoupper(substr($p['nombre'], 0, 1))) ?><?php endif; ?></div>
                <div class="tarjeta-contenido">
                    <h2><?= htmlspecialchars($p['nombre']) ?></h2>
                    <p><?= htmlspecialchars($p['clase'] ?: 'Aventurero') ?> · Nivel <?= $p['nivel'] ?><?= $p['especie'] ? ' · ' . htmlspecialchars($p['especie']) : '' ?></p>
                    <small>PG <?= $p['puntos_golpe'] ?>/<?= $p['puntos_golpe_max'] ?></small>
                </div>
                <div class="acciones"><a href="ver.php?id=<?= $p['id'] ?>">Ver</a><a href="formulario.php?id=<?= $p['id'] ?>">Editar</a></div>
            </article>
        <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
