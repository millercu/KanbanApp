<?php
// index.php
require_once 'config/db.php';

// Obtener todas las tareas ordenadas por fecha reciente
try {
    $stmt = $pdo->query("SELECT * FROM tareas ORDER BY fecha_creacion DESC");
    $tareas = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error al obtener las tareas: " . $e->getMessage();
    $tareas = [];
}

// Clasificar las tareas por estado
$pendientes  = array_filter($tareas, fn($t) => $t['estado'] === 'pendiente');
$en_proceso  = array_filter($tareas, fn($t) => $t['estado'] === 'en_proceso');
$completadas = array_filter($tareas, fn($t) => $t['estado'] === 'completado');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablero Kanban</title>
    <!-- Fuente Plus Jakarta Sans e Iconos Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>

    <header class="header">
        <div class="logo">
            <i class="fa-solid fa-kanban"></i>
            <h1>Mi tablero Kanban</h1>
        </div>
        <form id="form-nueva-tarea" class="form-tarea" action="api/crear_tarea.php" method="POST">
            <input type="text" name="titulo" placeholder="Título de la tarea..." required>
            <input type="text" name="descripcion" placeholder="Descripción opcional...">
            <button type="submit" class="btn-agregar">
                <i class="fa-solid fa-plus"></i> Agregar
            </button>
        </form>
    </header>

    <main class="kanban-container">

        <!-- Columna: Por Hacer -->
        <section class="columna col-pendiente">
            <div class="columna-header">
                <h2><i class="fa-regular fa-circle"></i> Por Hacer</h2>
                <span class="contador"><?= count($pendientes) ?></span>
            </div>
            <div class="lista-tareas">
                <?php foreach ($pendientes as $tarea): ?>
                    <article class="tarjeta-tarea" data-id="<?= $tarea['id'] ?>">
                        <h3><?= htmlspecialchars($tarea['titulo']) ?></h3>
                        <?php if (!empty($tarea['descripcion'])): ?>
                            <p><?= htmlspecialchars($tarea['descripcion']) ?></p>
                        <?php endif; ?>
                        <div class="acciones">
                            <button onclick="eliminarTarea(<?= $tarea['id'] ?>)" class="btn-mover btn-eliminar" title="Eliminar tarea">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            <button onclick="moverTarea(<?= $tarea['id'] ?>, 'en_proceso')" class="btn-mover">
                                En Proceso <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Columna: En Proceso -->
        <section class="columna col-proceso">
            <div class="columna-header">
                <h2><i class="fa-solid fa-spinner"></i> En Proceso</h2>
                <span class="contador"><?= count($en_proceso) ?></span>
            </div>
            <div class="lista-tareas">
                <?php foreach ($en_proceso as $tarea): ?>
                    <article class="tarjeta-tarea" data-id="<?= $tarea['id'] ?>">
                        <h3><?= htmlspecialchars($tarea['titulo']) ?></h3>
                        <?php if (!empty($tarea['descripcion'])): ?>
                            <p><?= htmlspecialchars($tarea['descripcion']) ?></p>
                        <?php endif; ?>
                        <div class="acciones">
                            <button onclick="eliminarTarea(<?= $tarea['id'] ?>)" class="btn-mover btn-eliminar" title="Eliminar tarea">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            <button onclick="moverTarea(<?= $tarea['id'] ?>, 'pendiente')" class="btn-mover secundario">
                                <i class="fa-solid fa-arrow-left"></i> Pendiente
                            </button>
                            <button onclick="moverTarea(<?= $tarea['id'] ?>, 'completado')" class="btn-mover">
                                Completar <i class="fa-solid fa-check"></i>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Columna: Completado -->
        <section class="columna col-completado">
            <div class="columna-header">
                <h2><i class="fa-regular fa-circle-check"></i> Completado</h2>
                <span class="contador"><?= count($completadas) ?></span>
            </div>
            <div class="lista-tareas">
                <?php foreach ($completadas as $tarea): ?>
                    <article class="tarjeta-tarea tarjeta-completada" data-id="<?= $tarea['id'] ?>">
                        <h3><?= htmlspecialchars($tarea['titulo']) ?></h3>
                        <?php if (!empty($tarea['descripcion'])): ?>
                            <p><?= htmlspecialchars($tarea['descripcion']) ?></p>
                        <?php endif; ?>
                        <div class="acciones">
                            <button onclick="eliminarTarea(<?= $tarea['id'] ?>)" class="btn-mover btn-eliminar" title="Eliminar tarea">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                            <button onclick="moverTarea(<?= $tarea['id'] ?>, 'en_proceso')" class="btn-mover secundario">
                                <i class="fa-solid fa-rotate-left"></i> Reabrir
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

    </main>

    </main>

    <!-- Nuevo Footer -->
    <footer class="footer">
        <p>By: Miller Cuesta 2026&copy; <span class="separador">|</span> Mi Kanban App v1.0</p>
        <div class="redes">
            <a href="https://github.com/tu-usuario" target="_blank" title="GitHub">
                <i class="fa-brands fa-github"></i>
            </a>
            <a href="https://linkedin.com/in/tu-perfil" target="_blank" title="LinkedIn">
                <i class="fa-brands fa-linkedin"></i>
            </a>
            <a href="#" title="Desarrollado con PHP y JS">
                <i class="fa-brands fa-php"></i>
            </a>
        </div>
    </footer>
    

    <script src="js/main.js"></script>
</body>
</html>