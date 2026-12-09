<?php
require 'config.php';
$usuario = exigir_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT * FROM personajes WHERE id = ? AND usuario_id = ?');
$stmt->execute([$id, $usuario['id']]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); exit('Personaje no encontrado.'); }
function texto($valor): string {
    $habilidades = json_decode((string) $valor, true);
    if (is_array($habilidades) && (isset($habilidades['acrobacias']) || isset($habilidades['fuerza']))) {
        $nombres = ['acrobacias' => 'Acrobacias', 'arcana' => 'Arcana', 'atletismo' => 'Atletismo', 'engano' => 'Engano', 'historia' => 'Historia', 'interpretacion' => 'Interpretacion', 'intimidacion' => 'Intimidacion', 'investigacion' => 'Investigacion', 'juego_de_manos' => 'Juego de manos', 'medicina' => 'Medicina', 'naturaleza' => 'Naturaleza', 'percepcion' => 'Percepcion', 'perspicacia' => 'Perspicacia', 'persuasion' => 'Persuasion', 'religion' => 'Religion', 'sigilo' => 'Sigilo', 'supervivencia' => 'Supervivencia', 'trato_con_animales' => 'Trato con animales'];
        $lineas = [];
        foreach ($habilidades as $id => $dato) {
            $nombre = $nombres[$id] ?? ucfirst($id);
            $lineas[] = $nombre . ': ' . (($dato['valor'] ?? 0) >= 0 ? '+' : '') . ($dato['valor'] ?? 0) . (!empty($dato['dominio']) ? ' (Dominio)' : '');
        }
        return implode('<br>', $lineas);
    }
    return nl2br(htmlspecialchars((string) $valor));
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= htmlspecialchars($p['nombre']) ?></title><link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="mejoras.css"><link rel="stylesheet" href="magia.css?v=1"><script src="ver_magia.js?v=2" defer></script></head>
<body><main class="contenedor ficha"><a class="volver" href="index.php">&larr; Volver a personajes</a><header class="perfil"><?php if ($p['imagen']): ?><img class="retrato" src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>"><?php endif; ?><div><p class="eyebrow">FICHA DE PERSONAJE</p><h1><?= htmlspecialchars($p['nombre']) ?></h1><p class="muted"><?= htmlspecialchars($p['clase'] ?: 'Aventurero') ?> &middot; Nivel <?= $p['nivel'] ?><?= $p['especie'] ? ' &middot; ' . htmlspecialchars($p['especie']) : '' ?></p></div></header><section class="estadisticas"><div><small>PG</small><strong><?= $p['puntos_golpe'] ?>/<?= $p['puntos_golpe_max'] ?></strong></div><div><small>CA</small><strong><?= $p['clase_armadura'] ?></strong></div><div><small>INICIATIVA</small><strong><?= $p['iniciativa'] >= 0 ? '+' : '' ?><?= $p['iniciativa'] ?></strong></div><div><small>VELOCIDAD</small><strong><?= htmlspecialchars($p['velocidad']) ?></strong></div><div><small>COMPETENCIA</small><strong>+<?= $p['bonificador_competencia'] ?></strong></div></section><section class="vista atributos-vista"><?php foreach (['fuerza'=>'FUE','destreza'=>'DES','constitucion'=>'CON','inteligencia'=>'INT','sabiduria'=>'SAB','carisma'=>'CAR'] as $campo => $etiqueta): ?><div><small><?= $etiqueta ?></small><strong><?= $p[$campo] ?></strong><span><?= floor(($p[$campo] - 10) / 2) >= 0 ? '+' : '' ?><?= floor(($p[$campo] - 10) / 2) ?></span></div><?php endforeach; ?></section><section class="lectura"><article><h2>Identidad</h2><p><strong>Jugador:</strong> <?= texto($p['jugador']) ?></p><p><strong>Trasfondo:</strong> <?= texto($p['trasfondo']) ?></p><p><strong>Alineamiento:</strong> <?= texto($p['alineamiento']) ?></p><p><strong>Experiencia:</strong> <?= $p['experiencia'] ?></p></article><article><h2>Aventura</h2><?php foreach (['salvaciones'=>'Salvaciones','habilidades'=>'Habilidades','ataques'=>'Ataques y conjuros','equipo'=>'Equipo','rasgos'=>'Rasgos y caracteristicas','personalidad'=>'Personalidad','ideales'=>'Ideales','vinculos'=>'Vinculos','defectos'=>'Defectos'] as $campo => $titulo): if ($p[$campo]): ?><h3><?= $titulo ?></h3><p><?= texto($p[$campo]) ?></p><?php endif; endforeach; ?></article></section><div class="acciones-ficha"><a class="boton" href="formulario.php?id=<?= $p['id'] ?>">Editar personaje</a><form method="post" action="eliminar.php" onsubmit="return confirm('Eliminar este personaje?')"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="boton peligro" type="submit">Eliminar</button></form></div></main></body></html>
