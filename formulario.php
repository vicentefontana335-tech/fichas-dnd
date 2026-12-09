<?php
require 'config.php';
$usuario = exigir_login();

$campos = ['nombre','jugador','clase','nivel','especie','trasfondo','alineamiento','experiencia','fuerza','destreza','constitucion','inteligencia','sabiduria','carisma','puntos_golpe','puntos_golpe_max','clase_armadura','iniciativa','velocidad','bonificador_competencia','inspiracion','percepcion_pasiva','dados_golpe','salvaciones_muerte','competencias_idiomas','edad','altura','peso','ojos','piel','cabello','organizaciones','tesoro','habilidad_conjuro','cd_salvacion_conjuro','bonificador_ataque_conjuro','conjuros','salvaciones','habilidades','ataques','equipo','rasgos','personalidad','ideales','vinculos','defectos'];
$defaults = ['nivel'=>1,'fuerza'=>10,'destreza'=>10,'constitucion'=>10,'inteligencia'=>10,'sabiduria'=>10,'carisma'=>10,'puntos_golpe'=>10,'puntos_golpe_max'=>10,'clase_armadura'=>10,'velocidad'=>'30 pies','bonificador_competencia'=>2,'experiencia'=>0,'iniciativa'=>0,'inspiracion'=>0,'percepcion_pasiva'=>10,'dados_golpe'=>'','salvaciones_muerte'=>''];
$personaje = $defaults;
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $stmt = db()->prepare('SELECT * FROM personajes WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$id, $usuario['id']]);
    $personaje = $stmt->fetch();
    if (!$personaje) { http_response_code(404); exit('Personaje no encontrado.'); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [];
    foreach ($campos as $campo) { $data[$campo] = trim($_POST[$campo] ?? ''); }
    $data['nombre'] = $data['nombre'] ?: 'Personaje sin nombre';
    $numeros = ['nivel','experiencia','fuerza','destreza','constitucion','inteligencia','sabiduria','carisma','puntos_golpe','puntos_golpe_max','clase_armadura','iniciativa','bonificador_competencia','inspiracion','percepcion_pasiva','cd_salvacion_conjuro','bonificador_ataque_conjuro'];
    foreach ($numeros as $campo) { $data[$campo] = (int)$data[$campo]; }
    $imagen = $personaje['imagen'] ?? null;
    if (!empty($_FILES['imagen']['name'])) {
        if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK || $_FILES['imagen']['size'] > 3 * 1024 * 1024) {
            $error = 'La imagen debe pesar menos de 3 MB.';
        } else {
            $tipo = mime_content_type($_FILES['imagen']['tmp_name']);
            $extensiones = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($extensiones[$tipo])) { $error = 'Usa una imagen JPG, PNG o WEBP.'; }
            else {
                $carpeta = __DIR__ . '/imagenes/personajes';
                if (!is_dir($carpeta)) { mkdir($carpeta, 0755, true); }
                $ruta = 'imagenes/personajes/' . bin2hex(random_bytes(12)) . '.' . $extensiones[$tipo];
                move_uploaded_file($_FILES['imagen']['tmp_name'], __DIR__ . '/' . $ruta);
                $imagen = $ruta;
            }
        }
    }
    if (!empty($_POST['quitar_imagen'])) { $imagen = null; }
    $data['imagen'] = $imagen;
    if (!empty($error)) { $personaje = array_merge($personaje, $data); }
    else {
    if ($id) {
        $sql = 'UPDATE personajes SET ' . implode(', ', array_map(fn($c) => "$c = :$c", array_merge($campos, ['imagen']))) . ' WHERE id = :id AND usuario_id = :usuario_id';
        $data['id'] = $id;
        $data['usuario_id'] = $usuario['id'];
    } else {
        $data['usuario_id'] = $usuario['id'];
        $columnas = array_merge(['usuario_id'], $campos, ['imagen']);
        $sql = 'INSERT INTO personajes (' . implode(', ', $columnas) . ') VALUES (:' . implode(', :', $columnas) . ')';
    }
    db()->prepare($sql)->execute($data);
    header('Location: index.php'); exit;
    }
}

function valor(array $p, string $campo): string { return htmlspecialchars((string)($p[$campo] ?? '')); }
function campo(array $p, string $nombre, string $etiqueta, string $tipo = 'text'): void {
    echo '<label>' . $etiqueta . '<input type="' . $tipo . '" name="' . $nombre . '" value="' . valor($p, $nombre) . '"></label>';
    if ($nombre === 'bonificador_competencia') {
        foreach (['inspiracion' => 'Inspiracion', 'percepcion_pasiva' => 'Percepcion pasiva', 'dados_golpe' => 'Dados de golpe', 'salvaciones_muerte' => 'Salvaciones de muerte', 'edad' => 'Edad', 'altura' => 'Altura', 'peso' => 'Peso', 'ojos' => 'Ojos', 'piel' => 'Piel', 'cabello' => 'Cabello', 'habilidad_conjuro' => 'Habilidad para conjuros', 'cd_salvacion_conjuro' => 'CD de salvacion', 'bonificador_ataque_conjuro' => 'Ataque de conjuro'] as $campoExtra => $etiquetaExtra) {
            $tipoExtra = in_array($campoExtra, ['inspiracion', 'percepcion_pasiva', 'cd_salvacion_conjuro', 'bonificador_ataque_conjuro'], true) ? 'number' : 'text';
            echo '<label>' . $etiquetaExtra . '<input type="' . $tipoExtra . '" name="' . $campoExtra . '" value="' . valor($p, $campoExtra) . '"></label>';
        }
        foreach (['competencias_idiomas' => 'Competencias e idiomas', 'organizaciones' => 'Organizaciones y aliados', 'tesoro' => 'Tesoro', 'conjuros' => 'Conjuros'] as $campoExtra => $etiquetaExtra) {
            echo '<label>' . $etiquetaExtra . '<textarea name="' . $campoExtra . '">' . valor($p, $campoExtra) . '</textarea></label>';
        }
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $id ? 'Editar' : 'Nueva' ?> ficha</title><link rel="stylesheet" href="styles.css"><link rel="stylesheet" href="mejoras.css"><link rel="stylesheet" href="habilidades.css?v=3"><link rel="stylesheet" href="combate.css?v=2"><link rel="stylesheet" href="retrato.css?v=1"><script src="habilidades.js?v=4" defer></script></head>
<body><main class="contenedor ficha"><a class="volver" href="index.php">← Volver a personajes</a><header class="titulo-ficha"><p class="eyebrow">FICHA DE PERSONAJE</p><h1><?= $id ? 'Editar personaje' : 'Nuevo personaje' ?></h1></header>
<?php if (!empty($error)): ?><p class="mensaje-error"><?= htmlspecialchars($error) ?></p><?php endif; ?><form method="post" enctype="multipart/form-data">
<section><h2>Identidad</h2><div class="rejilla"><?php campo($personaje,'nombre','Nombre'); campo($personaje,'jugador','Jugador'); campo($personaje,'clase','Clase'); campo($personaje,'nivel','Nivel','number'); campo($personaje,'especie','Especie'); campo($personaje,'trasfondo','Trasfondo'); campo($personaje,'alineamiento','Alineamiento'); campo($personaje,'experiencia','Experiencia','number'); ?></div></section>
<section><h2>Aspecto del personaje</h2><div class="campo-imagen"><?php if (!empty($personaje['imagen'])): ?><img src="<?= valor($personaje, 'imagen') ?>" alt="Retrato actual"><label class="checkbox"><input type="checkbox" name="quitar_imagen"> Quitar imagen actual</label><?php endif; ?><label>Imagen del personaje<input type="file" name="imagen" accept="image/jpeg,image/png,image/webp"><span>JPG, PNG o WEBP; hasta 3 MB.</span></label></div></section>
<section><h2>Atributos</h2><div class="atributos"><?php foreach (['fuerza'=>'Fuerza','destreza'=>'Destreza','constitucion'=>'Constitución','inteligencia'=>'Inteligencia','sabiduria'=>'Sabiduría','carisma'=>'Carisma'] as $n=>$e): ?><label><?= $e ?><input type="number" min="1" max="30" name="<?= $n ?>" value="<?= valor($personaje,$n) ?>"><span class="modificador" data-atributo="<?= $n ?>"></span></label><?php endforeach; ?></div></section>
<section><h2>Combate</h2><div class="rejilla"><?php campo($personaje,'puntos_golpe','Puntos de golpe','number'); campo($personaje,'puntos_golpe_max','PG máximos','number'); campo($personaje,'clase_armadura','Clase de armadura','number'); campo($personaje,'iniciativa','Iniciativa','number'); campo($personaje,'velocidad','Velocidad'); campo($personaje,'bonificador_competencia','Bonificador de competencia','number'); ?></div></section>
<section><h2>Detalles de aventura</h2><div class="rejilla texto"><label>Salvaciones<textarea name="salvaciones"><?= valor($personaje,'salvaciones') ?></textarea></label><label>Habilidades<textarea name="habilidades"><?= valor($personaje,'habilidades') ?></textarea></label><label>Ataques y conjuros<textarea name="ataques"><?= valor($personaje,'ataques') ?></textarea></label><label>Equipo<textarea name="equipo"><?= valor($personaje,'equipo') ?></textarea></label><label>Rasgos y características<textarea name="rasgos"><?= valor($personaje,'rasgos') ?></textarea></label><label>Personalidad<textarea name="personalidad"><?= valor($personaje,'personalidad') ?></textarea></label><label>Ideales<textarea name="ideales"><?= valor($personaje,'ideales') ?></textarea></label><label>Vínculos<textarea name="vinculos"><?= valor($personaje,'vinculos') ?></textarea></label><label>Defectos<textarea name="defectos"><?= valor($personaje,'defectos') ?></textarea></label></div></section>
<button class="boton" type="submit">Guardar personaje</button></form></main><script>document.querySelectorAll('.modificador').forEach(s=>{const i=document.querySelector('[name="'+s.dataset.atributo+'"]');const actualizar=()=>{const n=Math.floor((+i.value-10)/2);s.textContent=(n>=0?'+':'')+n};i.addEventListener('input',actualizar);actualizar()})</script></body></html>
