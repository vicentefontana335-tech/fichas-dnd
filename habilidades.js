document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('.ficha form');
    const atributos = document.querySelector('.atributos');
    const retrato = document.querySelector('.campo-imagen');
    if (!form || !atributos || !retrato) return;

    const convertirEnCampoOculto = (nombre) => {
        const campo = document.querySelector(`[name="${nombre}"]`);
        const etiqueta = campo?.closest('label');
        if (!campo || !etiqueta) return null;
        const oculto = document.createElement('input');
        oculto.type = 'hidden';
        oculto.name = nombre;
        oculto.value = campo.value;
        form.append(oculto);
        etiqueta.remove();
        return oculto;
    };
    const campoHabilidades = convertirEnCampoOculto('habilidades');
    const campoSalvaciones = convertirEnCampoOculto('salvaciones');

    const apariencia = ['edad', 'altura', 'peso', 'ojos', 'piel', 'cabello'];
    const grupoApariencia = document.createElement('div');
    grupoApariencia.className = 'personalizacion-retrato';
    grupoApariencia.innerHTML = '<strong>Caracteristicas</strong>';
    apariencia.forEach((nombre) => {
        const campo = document.querySelector(`[name="${nombre}"]`);
        const etiqueta = campo?.closest('label');
        if (etiqueta) grupoApariencia.append(etiqueta);
    });
    if (grupoApariencia.children.length > 1) retrato.append(grupoApariencia);

    const seccionDetalles = Array.from(document.querySelectorAll('.ficha form section')).find((seccion) => seccion.querySelector('h2')?.textContent.includes('Detalles'));
    const rejillaDetalles = seccionDetalles?.querySelector('.rejilla.texto');
    const moverAventura = ['competencias_idiomas', 'organizaciones', 'tesoro'];
    if (rejillaDetalles) {
        moverAventura.forEach((nombre) => {
            const etiqueta = document.querySelector(`[name="${nombre}"]`)?.closest('label');
            if (etiqueta) rejillaDetalles.append(etiqueta);
        });
    }

    const camposMagia = ['habilidad_conjuro', 'cd_salvacion_conjuro', 'bonificador_ataque_conjuro', 'conjuros'];
    if (seccionDetalles) {
        const magia = document.createElement('div');
        magia.className = 'bloque-magia';
        magia.innerHTML = '<h3>Magia</h3><div class="estadisticas-conjuros"></div>';
        const estadisticas = magia.querySelector('.estadisticas-conjuros');
        camposMagia.forEach((nombre) => {
            const etiqueta = document.querySelector(`[name="${nombre}"]`)?.closest('label');
            if (etiqueta) {
                if (nombre !== 'conjuros') etiqueta.classList.add('dato-conjuro', `dato-${nombre}`);
                (nombre === 'conjuros' ? magia : estadisticas).append(etiqueta);
            }
        });
        seccionDetalles.append(magia);
    }

    const campoMuerte = document.querySelector('[name="salvaciones_muerte"]');
    const etiquetaMuerte = campoMuerte?.closest('label');
    if (campoMuerte && etiquetaMuerte) {
        const [exitosGuardados, fallosGuardados] = (campoMuerte.value || '0/0').split('/').map((valor) => Math.min(3, Math.max(0, Number(valor) || 0)));
        const bloqueMuerte = document.createElement('div');
        bloqueMuerte.className = 'salvaciones-muerte';
        bloqueMuerte.innerHTML = '<strong>Salvaciones de muerte</strong><div><span>Exitos</span><span class="marcas exitos"></span></div><div><span>Fallos</span><span class="marcas fallos"></span></div>';
        campoMuerte.type = 'hidden';
        bloqueMuerte.append(campoMuerte);
        ['exitos', 'fallos'].forEach((tipo) => {
            const contenedor = bloqueMuerte.querySelector(`.${tipo}`);
            const marcadas = tipo === 'exitos' ? exitosGuardados : fallosGuardados;
            for (let indice = 0; indice < 3; indice += 1) {
                const marca = document.createElement('input');
                marca.type = 'checkbox';
                marca.checked = indice < marcadas;
                marca.setAttribute('aria-label', `${tipo} ${indice + 1}`);
                contenedor.append(marca);
            }
        });
        bloqueMuerte.addEventListener('change', () => {
            const exitos = bloqueMuerte.querySelectorAll('.exitos input:checked').length;
            const fallos = bloqueMuerte.querySelectorAll('.fallos input:checked').length;
            campoMuerte.value = `${exitos}/${fallos}`;
        });
        etiquetaMuerte.replaceWith(bloqueMuerte);
    }

    const atributosSalvacion = [['fuerza', 'Fuerza'], ['destreza', 'Destreza'], ['constitucion', 'Constitucion'], ['inteligencia', 'Inteligencia'], ['sabiduria', 'Sabiduria'], ['carisma', 'Carisma']];
    let guardadasSalvaciones = {};
    try { guardadasSalvaciones = JSON.parse(campoSalvaciones?.value || '{}'); } catch (_) { guardadasSalvaciones = {}; }
    const tablaSalvaciones = document.createElement('div');
    tablaSalvaciones.className = 'tabla-salvaciones';
    tablaSalvaciones.innerHTML = '<div class="titulo-salvaciones"><span>Salvaciones</span><span>Valor</span><span>Dominio</span></div>';
    atributosSalvacion.forEach(([id, nombre]) => {
        const fila = document.createElement('label');
        fila.className = 'fila-salvacion';
        fila.dataset.atributo = id;
        fila.innerHTML = `<span>${nombre}</span><input type="number" aria-label="Salvacion de ${nombre}"><input type="checkbox" aria-label="Dominio en salvacion de ${nombre}">`;
        const [valor, dominio] = fila.querySelectorAll('input');
        valor.value = guardadasSalvaciones[id]?.valor ?? '';
        dominio.checked = Boolean(guardadasSalvaciones[id]?.dominio);
        tablaSalvaciones.append(fila);
    });
    atributos.closest('section').append(tablaSalvaciones);

    const habilidades = [
        ['acrobacias', 'Acrobacias', 'destreza'], ['arcana', 'Arcana', 'inteligencia'],
        ['atletismo', 'Atletismo', 'fuerza'], ['engano', 'Engano', 'carisma'],
        ['historia', 'Historia', 'inteligencia'], ['interpretacion', 'Interpretacion', 'carisma'],
        ['intimidacion', 'Intimidacion', 'carisma'], ['investigacion', 'Investigacion', 'inteligencia'],
        ['juego_de_manos', 'Juego de manos', 'destreza'], ['medicina', 'Medicina', 'sabiduria'],
        ['naturaleza', 'Naturaleza', 'inteligencia'], ['percepcion', 'Percepcion', 'sabiduria'],
        ['perspicacia', 'Perspicacia', 'sabiduria'], ['persuasion', 'Persuasion', 'carisma'],
        ['religion', 'Religion', 'inteligencia'], ['sigilo', 'Sigilo', 'destreza'],
        ['supervivencia', 'Supervivencia', 'sabiduria'], ['trato_con_animales', 'Trato con animales', 'sabiduria']
    ];
    let guardadas = {};
    try { guardadas = JSON.parse(campoHabilidades?.value || '{}'); } catch (_) { guardadas = {}; }

    const tabla = document.createElement('div');
    tabla.className = 'tabla-habilidades';
    tabla.innerHTML = '<div class="titulo-habilidades"><span>Habilidades</span><span>Valor</span><span>Dominio</span></div>';
    habilidades.forEach(([id, nombre, atributo]) => {
        const fila = document.createElement('label');
        fila.className = 'fila-habilidad';
        fila.dataset.atributo = atributo;
        fila.dataset.id = id;
        fila.innerHTML = `<span>${nombre}<small>${atributo.slice(0, 3).toUpperCase()}</small></span><input type="number" aria-label="Valor de ${nombre}"><input type="checkbox" aria-label="Dominio en ${nombre}">`;
        const [valor, dominio] = fila.querySelectorAll('input');
        valor.value = guardadas[id]?.valor ?? '';
        dominio.checked = Boolean(guardadas[id]?.dominio);
        tabla.append(fila);
    });
    atributos.closest('section').append(tabla);

    const actualizar = () => {
        const competencia = Number(document.querySelector('[name="bonificador_competencia"]')?.value || 0);
        tablaSalvaciones.querySelectorAll('.fila-salvacion').forEach((fila) => {
            const atributo = Number(document.querySelector(`[name="${fila.dataset.atributo}"]`)?.value || 10);
            const [valor, dominio] = fila.querySelectorAll('input');
            valor.value = Math.floor((atributo - 10) / 2) + (dominio.checked ? competencia : 0);
        });
        tabla.querySelectorAll('.fila-habilidad').forEach((fila) => {
            const atributo = Number(document.querySelector(`[name="${fila.dataset.atributo}"]`)?.value || 10);
            const [valor, dominio] = fila.querySelectorAll('input');
            valor.value = Math.floor((atributo - 10) / 2) + (dominio.checked ? competencia : 0);
        });
    };
    tabla.addEventListener('change', actualizar);
    tablaSalvaciones.addEventListener('change', actualizar);
    document.querySelectorAll('.atributos input, [name="bonificador_competencia"]').forEach((input) => input.addEventListener('input', actualizar));
    actualizar();

    form.addEventListener('submit', () => {
        const salvaciones = {};
        tablaSalvaciones.querySelectorAll('.fila-salvacion').forEach((fila) => {
            const [valor, dominio] = fila.querySelectorAll('input');
            salvaciones[fila.dataset.atributo] = { valor: Number(valor.value || 0), dominio: dominio.checked };
        });
        if (campoSalvaciones) campoSalvaciones.value = JSON.stringify(salvaciones);
        const resultado = {};
        tabla.querySelectorAll('.fila-habilidad').forEach((fila) => {
            const [valor, dominio] = fila.querySelectorAll('input');
            resultado[fila.dataset.id] = { valor: Number(valor.value || 0), dominio: dominio.checked };
        });
        if (campoHabilidades) campoHabilidades.value = JSON.stringify(resultado);
    });
});
