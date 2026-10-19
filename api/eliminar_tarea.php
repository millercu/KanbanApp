<?php
// api/eliminar_tarea.php

require_once '../config/db.php';

header('Content-Type: application/json; charset=utf-8');

$input = file_get_contents('php://input');
$data = json_decode($input, true);

$id = $data['id'] ?? null;

if ($id) {
    try {
        // Eliminar la tarea de la base de datos
        $sql = "DELETE FROM tareas WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => (int) $id]);

        echo json_encode([
            'exito' => true,
            'mensaje' => 'Tarea eliminada correctamente'
        ]);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'exito' => false,
            'error' => 'Error al eliminar: ' . $e->getMessage()
        ]);
        exit;
    }
}

http_response_code(400);
echo json_encode([
    'exito' => false,
    'error' => 'ID de tarea no proporcionado'
]);
exit;
?>