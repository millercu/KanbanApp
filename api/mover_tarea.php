<?php
// api/mover_tarea.php

require_once '../config/db.php';

// Retornar siempre respuestas en formato JSON
header('Content-Type: application/json; charset=utf-8');

// Obtener datos recibidos mediante JSON (Fetch API) o POST tradicional
$input = file_get_contents('php://input');
$data = json_decode($input, true);

$id = $data['id'] ?? $_POST['id'] ?? null;
$nuevoEstado = $data['estado'] ?? $_POST['estado'] ?? null;

// Validar estados permitidos según la columna
$estadosPermitidos = ['pendiente', 'en_proceso', 'completado'];

if ($id && in_array($nuevoEstado, $estadosPermitidos, true)) {
    try {
        $sql = "UPDATE tareas SET estado = :estado WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':estado' => $nuevoEstado,
            ':id'     => (int) $id
        ]);

        echo json_encode([
            'exito' => true,
            'mensaje' => 'Estado de la tarea actualizado con éxito'
        ]);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'exito' => false,
            'error' => 'Error en la base de datos: ' . $e->getMessage()
        ]);
        exit;
    }
}

http_response_code(400);
echo json_encode([
    'exito' => false,
    'error' => 'Parámetros inválidos o incompletos'
]);
exit;
?>