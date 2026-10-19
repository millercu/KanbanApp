<?php
// api/mover_tarea.php
require_once '../config/db.php';
date_default_timezone_set('America/Bogota');
header('Content-Type: application/json; charset=utf-8');

// 1. Intentar leer por $_POST (FormData)
$id = $_POST['id'] ?? null;
$nuevoEstado = $_POST['estado'] ?? null;

// 2. Si no viene por $_POST, intentamos leer por JSON (por si acaso el JS antiguo sigue activo)
if (!$id) {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    $id = $data['id'] ?? null;
    $nuevoEstado = $data['estado'] ?? $nuevoEstado;
}

$estadosPermitidos = ['pendiente', 'en_proceso', 'completado'];

if ($id && in_array($nuevoEstado, $estadosPermitidos, true)) {
    try {
        if ($nuevoEstado === 'completado') {
            $fecha_actual = date('Y-m-d H:i:s');
            $sql = "UPDATE tareas SET estado = :estado, fecha_finalizacion = :fecha_fin WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':estado' => $nuevoEstado, ':fecha_fin' => $fecha_actual, ':id' => (int) $id]);
        } else {
            $sql = "UPDATE tareas SET estado = :estado, fecha_finalizacion = NULL WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':estado' => $nuevoEstado, ':id' => (int) $id]);
        }

        echo json_encode(['exito' => true]);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['exito' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

http_response_code(400);
echo json_encode(['exito' => false, 'error' => 'Datos inválidos']);
?>