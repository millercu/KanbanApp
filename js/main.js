// js/main.js

async function moverTarea(id, nuevoEstado) {
    try {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('estado', nuevoEstado);

        const respuesta = await fetch('api/mover_tarea.php', {
            method: 'POST',
            body: formData // FormData maneja automáticamente el tipo de contenido sin bloqueos móviles
        });
        
        const resultado = await respuesta.json();

        if (resultado.exito) {
            sincronizarTablero();
        } else {
            alert('No se pudo mover la tarea: ' + (resultado.error || 'Error.'));
        }
    } catch (error) {
        console.error('Error de red:', error);
    }
}

async function eliminarTarea(id) {
    if (!confirm('¿Deseas eliminar esta tarea de forma permanente?')) return;

    try {
        const formData = new FormData();
        formData.append('id', id);

        const respuesta = await fetch('api/eliminar_tarea.php', {
            method: 'POST',
            body: formData
        });
        
        const resultado = await respuesta.json();

        if (resultado.exito) {
            sincronizarTablero();
        } else {
            alert('No se pudo eliminar.');
        }
    } catch (error) {
        console.error('Error de red:', error);
    }
}

// Función silenciosa que consulta al servidor si hubo cambios y redibuja las columnas sin parpadeos bruscos
async function sincronizarTablero() {
    // Si el usuario está escribiendo en algún input, evitamos actualizar para no interrumpirle
    const activo = document.activeElement;
    if (activo && (activo.tagName === 'INPUT' || activo.tagName === 'TEXTAREA')) {
        return; 
    }

    try {
        const respuesta = await fetch('api/obtener_tareas.php');
        const data = await respuesta.json();

        if (data.exito) {
            actualizarDOM(data.tareas, data.tiempo_actual);
        }
    } catch (error) {
        console.error('Error en sincronización en segundo plano:', error);
    }
}

// Reorganiza las tarjetas en las columnas de manera dinámica
function actualizarDOM(tareas, tiempoActual) {
    const colPendiente = document.querySelector('.col-pendiente .lista-tareas');
    const colProceso = document.querySelector('.col-proceso .lista-tareas');
    const colCompletado = document.querySelector('.col-completado .lista-tareas');
    
    if (!colPendiente || !colProceso || !colCompletado) return;

    let htmlPendientes = '';
    let htmlProceso = '';
    let htmlCompletadas = '';
    let countP = 0, countPr = 0, countC = 0;

    tareas.forEach(tarea => {
        // Lógica de 1 hora para completados recientes vs historial
        if (tarea.estado === 'pendiente') {
            countP++;
            htmlPendientes += generarHTMLTarjeta(tarea);
        } else if (tarea.estado === 'en_proceso') {
            countPr++;
            htmlProceso += generarHTMLTarjeta(tarea);
        } else if (tarea.estado === 'completado') {
            let esReciente = true;
            if (tarea.fecha_finalizacion) {
                const diff = tiempoActual - Math.floor(new Date(tarea.fecha_finalizacion).getTime() / 1000);
                if (diff > 3600) esReciente = false; // Se va al historial
            }
            if (esReciente) {
                countC++;
                htmlCompletadas += generarHTMLTarjetaCompletada(tarea);
            }
        }
    });

    // Inyectamos el HTML de forma limpia solo si cambió la estructura
    if (colPendiente.innerHTML !== htmlPendientes) colPendiente.innerHTML = htmlPendientes;
    if (colProceso.innerHTML !== htmlProceso) colProceso.innerHTML = htmlProceso;
    if (colCompletado.innerHTML !== htmlCompletadas) colCompletado.innerHTML = htmlCompletadas;

    // Actualizar contadores visuales de las columnas
    document.querySelector('.col-pendiente .contador').textContent = countP;
    document.querySelector('.col-proceso .contador').textContent = countPr;
    document.querySelector('.col-completado .contador').textContent = countC;
}

function generarHTMLTarjeta(tarea) {
    const fechaFormateada = formatearFecha(tarea.fecha_limite);
    const destinoProceso = tarea.estado === 'pendiente' ? 'en_proceso' : 'pendiente';
    const iconoBoton = tarea.estado === 'pendiente' ? 'En Proceso <i class="fa-solid fa-arrow-right"></i>' : '<i class="fa-solid fa-arrow-left"></i>';
    const claseBotonExtra = tarea.estado === 'en_proceso' ? 'secundario' : '';

    return `
        <article class="tarjeta-tarea" data-id="${tarea.id}">
            <h3><span class="fecha-inline">${fechaFormateada} -</span> ${escapeHtml(tarea.titulo)}</h3>
            ${tarea.descripcion ? `<p>${escapeHtml(tarea.descripcion)}</p>` : ''}
            <div class="acciones">
                <button onclick="eliminarTarea(${tarea.id})" class="btn-mover btn-eliminar"><i class="fa-solid fa-trash"></i></button>
                ${tarea.estado === 'en_proceso' ? `<button onclick="moverTarea(${tarea.id}, 'pendiente')" class="btn-mover secundario"><i class="fa-solid fa-arrow-left"></i></button>` : ''}
                <button onclick="moverTarea(${tarea.id}, '${tarea.estado === 'pendiente' ? 'en_proceso' : 'completado'}')" class="btn-mover ${claseBotonExtra}">
                    ${tarea.estado === 'pendiente' ? 'En Proceso <i class="fa-solid fa-arrow-right"></i>' : 'Completar <i class="fa-solid fa-check"></i>'}
                </button>
            </div>
        </article>
    `;
}

function generarHTMLTarjetaCompletada(tarea) {
    const fechaFormateada = formatearFecha(tarea.fecha_limite);
    return `
        <article class="tarjeta-tarea tarjeta-completada" data-id="${tarea.id}">
            <h3><span class="fecha-inline">${fechaFormateada} -</span> ${escapeHtml(tarea.titulo)}</h3>
            ${tarea.descripcion ? `<p>${escapeHtml(tarea.descripcion)}</p>` : ''}
            <div class="acciones">
                <button onclick="eliminarTarea(${tarea.id})" class="btn-mover btn-eliminar"><i class="fa-solid fa-trash"></i></button>
                <button onclick="moverTarea(${tarea.id}, 'en_proceso')" class="btn-mover secundario"><i class="fa-solid fa-rotate-left"></i> Reabrir</button>
            </div>
        </article>
    `;
}

function formatearFecha(fechaStr) {
    if (!fechaStr) return '';
    const d = new Date(fechaStr);
    const dia = String(d.getDate()).padStart(2, '0');
    const mes = String(d.path ? d.getMonth() + 1 : (d.getMonth() + 1)).padStart(2, '0');
    const anio = String(d.getFullYear()).slice(-2);
    const hora = String(d.getHours()).padStart(2, '0');
    const min = String(d.getMinutes()).padStart(2, '0');
    return `${dia}/${mes}/${anio} ${hora}:${min}`;
}

function escapeHtml(text) {
    if (!text) return '';
    return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
}

// Inicialización y sondeo silencioso cada 4 segundos
document.addEventListener('DOMContentLoaded', () => {
    const inputFecha = document.getElementById('fecha_limite');
    if(inputFecha) {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        inputFecha.value = now.toISOString().slice(0,16);
        inputFecha.min = now.toISOString().slice(0,16);
    }

    // Activar la sincronización automática silenciosa cada 4 segundos
    setInterval(sincronizarTablero, 4000);
});

function toggleHistorial() {
    const seccion = document.getElementById('seccion-historial');
    const btn = document.getElementById('btn-toggle-historial');
    
    if (seccion.style.display === 'none' || seccion.style.display === '') {
        seccion.style.display = 'block';
        btn.innerHTML = '<i class="fa-solid fa-chevron-up"></i> Ocultar Historial';
    } else {
        seccion.style.display = 'none';
        btn.innerHTML = '<i class="fa-solid fa-clock-rotate-left"></i> Ver Historial de Tareas';
    }
}