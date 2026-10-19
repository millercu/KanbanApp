<?php
// api/obtener_tareas.php
require_once '../config/db.php';
date_default_timezone_set('America/Bogota');
header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->query("SELECT * FROM tareas ORDER BY fecha_creacion DESC");
    $tareas = $stmt->fetchAll();
    
    // Devolvemos las tareas y el tiempo actual del servidor para cálculos precisos
    echo json_encode([
        'exito' => true,
        'tareas' => $tareas,
        'tiempo_actual' => time()
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'exito' => false,
        'error' => $e->getMessage()
    ]);
}
?>