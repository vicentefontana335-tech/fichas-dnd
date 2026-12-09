document.addEventListener('DOMContentLoaded', async () => {
    const titulos = {
        PG: 'Puntos de golpe', CA: 'Clase de armadura', INICIATIVA: 'Iniciativa', VELOCIDAD: 'Velocidad', COMPETENCIA: 'Bonificador de competencia',
        FUE: 'Fuerza', DES: 'Destreza', CON: 'Constitucion', INT: 'Inteligencia', SAB: 'Sabiduria', CAR: 'Carisma'
    };
    document.querySelectorAll('.estadisticas small, .atributos-vista small').forEach((titulo) => {
        const texto = titulo.textContent.trim();
        if (titulos[texto]) titulo.textContent = titulos[texto];
    });
    const id = new URLSearchParams(window.location.search).get('id');
    const acciones = document.querySelector('.acciones-ficha');
    if (!id || !acciones) return;
    try {
        const respuesta = await fetch(`magia.php?id=${encodeURIComponent(id)}`);
        if (!respuesta.ok) return;
        const magia = await respuesta.json();
        if (!magia.habilidad_conjuro && !magia.cd_salvacion_conjuro && !magia.bonificador_ataque_conjuro && !magia.conjuros) return;
        const seccion = document.createElement('section');
        seccion.className = 'lectura magia-lectura';
        const datos = document.createElement('article');
        const titulo = document.createElement('h2');
        titulo.textContent = 'Caracteristicas magicas';
        datos.append(titulo);
        const resumen = document.createElement('div');
        resumen.className = 'resumen-magia';
        [['Habilidad para lanzar conjuros', magia.habilidad_conjuro || '-'], ['CD de salvacion de conjuros', magia.cd_salvacion_conjuro || '-'], ['Bonificador de ataque de conjuro', magia.bonificador_ataque_conjuro ? `${magia.bonificador_ataque_conjuro >= 0 ? '+' : ''}${magia.bonificador_ataque_conjuro}` : '-']].forEach(([etiqueta, valor]) => {
            const bloque = document.createElement('div');
            const nombre = document.createElement('small');
            nombre.textContent = etiqueta;
            const numero = document.createElement('strong');
            numero.textContent = valor;
            bloque.append(nombre, numero);
            resumen.append(bloque);
        });
        datos.append(resumen);
        if (magia.conjuros) {
            const encabezado = document.createElement('h3');
            encabezado.textContent = 'Conjuros';
            const contenido = document.createElement('p');
            contenido.textContent = magia.conjuros;
            datos.append(encabezado, contenido);
        }
        seccion.append(datos);
        acciones.before(seccion);
    } catch (_) {}
});
