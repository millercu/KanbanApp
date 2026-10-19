<?php
require_once 'config/db.php';
date_default_timezone_set('America/Bogota');

try {
    $stmt = $pdo->query("SELECT * FROM tareas ORDER BY fecha_creacion DESC");
    $tareas = $stmt->fetchAll();
} catch (PDOException $e) {
    $tareas = [];
}

$pendientes = [];
$en_proceso = [];
$completadas_recientes = [];
$historial = [];

$tiempo_actual = time();

foreach ($tareas as $t) {
    if ($t['estado'] === 'pendiente') {
        $pendientes[] = $t;
    } elseif ($t['estado'] === 'en_proceso') {
        $en_proceso[] = $t;
    } elseif ($t['estado'] === 'completado') {
        if ($t['fecha_finalizacion']) {
            $diferencia_segundos = $tiempo_actual - strtotime($t['fecha_finalizacion']);
            if ($diferencia_segundos <= 3600) { 
                $completadas_recientes[] = $t;
            } else {
                $historial[] = $t;
            }
        } else {
            $completadas_recientes[] = $t;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Icono de la aplicación -->
    <link rel="icon" type="image/png" href="img/icon.png">
    <link rel="apple-touch-icon" href="img/icon.png">

    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#2563eb">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Mi tablero Kanban</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/index.css?v=6">
</head>
<body>

    <header class="header">
        <div class="logo">
            <i class="fa-solid fa-kanban"></i><h1>Crea una tarea</h1>
        </div>
        <form id="form-nueva-tarea" class="form-tarea" action="api/crear_tarea.php" method="POST">
            <input type="text" name="titulo" placeholder="Título de la tarea..." required>
            <input type="text" name="descripcion" placeholder="Descripción opcional...">
            
            <input type="datetime-local" id="fecha_limite" name="fecha_limite" title="Fecha y hora límite">
            <button type="submit" class="btn-agregar"><i class="fa-solid fa-plus"></i> Agregar</button>
        </form>
    </header>

    <main class="kanban-container">
        <!-- Por Hacer -->
        <section class="columna col-pendiente">
            <div class="columna-header">
                <h2><i class="fa-regular fa-circle"></i> Por Hacer</h2><span class="contador"><?= count($pendientes) ?></span>
            </div>
            <div class="lista-tareas">
                <?php foreach ($pendientes as $tarea): ?>
                    <article class="tarjeta-tarea" data-id="<?= $tarea['id'] ?>">
                        <h3>
                            <span class="fecha-inline"><?= date('d/m/y H:i', strtotime($tarea['fecha_limite'])) ?> -</span> 
                            <?= htmlspecialchars($tarea['titulo']) ?>
                        </h3>
                        <?php if (!empty($tarea['descripcion'])): ?><p><?= htmlspecialchars($tarea['descripcion']) ?></p><?php endif; ?>
                        <div class="acciones">
                            <button onclick="eliminarTarea(<?= $tarea['id'] ?>)" class="btn-mover btn-eliminar"><i class="fa-solid fa-trash"></i></button>
                            <button onclick="moverTarea(<?= $tarea['id'] ?>, 'en_proceso')" class="btn-mover">En Proceso <i class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- En Proceso -->
        <section class="columna col-proceso">
            <div class="columna-header">
                <h2><i class="fa-solid fa-spinner"></i> En Proceso</h2><span class="contador"><?= count($en_proceso) ?></span>
            </div>
            <div class="lista-tareas">
                <?php foreach ($en_proceso as $tarea): ?>
                    <article class="tarjeta-tarea" data-id="<?= $tarea['id'] ?>">
                        <h3>
                            <span class="fecha-inline"><?= date('d/m/y H:i', strtotime($tarea['fecha_limite'])) ?> -</span> 
                            <?= htmlspecialchars($tarea['titulo']) ?>
                        </h3>
                        <?php if (!empty($tarea['descripcion'])): ?><p><?= htmlspecialchars($tarea['descripcion']) ?></p><?php endif; ?>
                        <div class="acciones">
                            <button onclick="eliminarTarea(<?= $tarea['id'] ?>)" class="btn-mover btn-eliminar"><i class="fa-solid fa-trash"></i></button>
                            <button onclick="moverTarea(<?= $tarea['id'] ?>, 'pendiente')" class="btn-mover secundario"><i class="fa-solid fa-arrow-left"></i></button>
                            <button onclick="moverTarea(<?= $tarea['id'] ?>, 'completado')" class="btn-mover">Completar <i class="fa-solid fa-check"></i></button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Completado (Recientes < 1 hora) -->
        <section class="columna col-completado">
            <div class="columna-header">
                <h2><i class="fa-regular fa-circle-check"></i> Completado </h2><span class="contador"><?= count($completadas_recientes) ?></span>
            </div>
            <div class="lista-tareas">
                <?php foreach ($completadas_recientes as $tarea): ?>
                    <article class="tarjeta-tarea tarjeta-completada" data-id="<?= $tarea['id'] ?>">
                        <h3>
                            <span class="fecha-inline"><?= date('d/m/y H:i', strtotime($tarea['fecha_limite'])) ?> -</span> 
                            <?= htmlspecialchars($tarea['titulo']) ?>
                        </h3>
                        <?php if (!empty($tarea['descripcion'])): ?><p><?= htmlspecialchars($tarea['descripcion']) ?></p><?php endif; ?>
                        <div class="acciones">
                            <button onclick="eliminarTarea(<?= $tarea['id'] ?>)" class="btn-mover btn-eliminar"><i class="fa-solid fa-trash"></i></button>
                            <button onclick="moverTarea(<?= $tarea['id'] ?>, 'en_proceso')" class="btn-mover secundario"><i class="fa-solid fa-rotate-left"></i> Reabrir</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <!-- Historial -->
    <div class="contenedor-historial">
        <button id="btn-toggle-historial" onclick="toggleHistorial()">
            <i class="fa-solid fa-clock-rotate-left"></i> Ver Historial de Tareas (<?= count($historial) ?>)
        </button>
        <section id="seccion-historial" style="display: none;">
            <div class="tabla-responsiva">
                <table>
                    <thead>
                        <tr>
                            <th>Tarea</th>
                            <th>Descripción</th>
                            <th>Fecha Creación</th>
                            <th>Fecha Finalización</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($historial) > 0): ?>
                            <?php foreach ($historial as $h): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($h['titulo']) ?></strong></td>
                                    <td><?= htmlspecialchars($h['descripcion']) ?></td>
                                    <td><?= date('d/m/y H:i', strtotime($h['fecha_creacion'])) ?></td>
                                    <td><?= date('d/m/y H:i', strtotime($h['fecha_finalizacion'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align: center;">No hay tareas en el historial.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Footer  -->
    <footer class="footer">
        <p>By: Miller Cuesta 2026&copy; <span class="separador">|</span> Mi Kanban App v1.0</p>
        <div class="redes">
            <a href="https://github.com/millercu/KanbanApp" target="_blank" title="GitHub"><i class="fa-brands fa-github"></i></a>
            <a href="#" target="_blank" title="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
            <a href="#" title="PHP y JS"><i class="fa-brands fa-php"></i></a>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>