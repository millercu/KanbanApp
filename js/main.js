// js/main.js

/**
 * Envía una petición asíncrona a la API para cambiar el estado de una tarea
 * y actualiza la vista dinámicamente.
 * 
 * @param {number} id - Identificador de la tarea
 * @param {string} nuevoEstado - Nuevo estado ('pendiente', 'en_proceso', 'completado')
 */
async function moverTarea(id, nuevoEstado) {
    try {
        const respuesta = await fetch('api/mover_tarea.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: id,
                estado: nuevoEstado
            })
        });

        const resultado = await respuesta.json();

        if (resultado.exito) {
            // Recargar la página para reorganizar las columnas en el HTML
            window.location.reload();
        } else {
            alert('No se pudo mover la tarea: ' + (resultado.error || 'Ocurrió un error inesperado.'));
        }
    } catch (error) {
        console.error('Error en la comunicación con el servidor:', error);
        alert('Error de conexión al intentar mover la tarea.');
    }
}

/**
 * Solicita confirmación y envía la petición a la API para eliminar una tarea.
 * 
 * @param {number} id - Identificador de la tarea a eliminar
 */
async function eliminarTarea(id) {
    // Pedir confirmación al usuario para evitar borrados accidentales
    if (!confirm('¿Estás seguro de que deseas eliminar esta tarea de forma permanente?')) {
        return; 
    }

    try {
        const respuesta = await fetch('api/eliminar_tarea.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: id })
        });

        const resultado = await respuesta.json();

        if (resultado.exito) {
            window.location.reload(); // Recargar para ver los cambios
        } else {
            alert('No se pudo eliminar: ' + (resultado.error || 'Error desconocido.'));
        }
    } catch (error) {
        console.error('Error en la comunicación con el servidor:', error);
        alert('Error de conexión al intentar eliminar la tarea.');
    }
}