<?php
// api/eliminar_tarea.php
require_once '../config/db.php';
date_default_timezone_set('America/Bogota');
header('Content-Type: application/json; charset=utf-8');

// Recibimos el ID por POST tradicional (compatible con FormData en móviles y PC)
$id = $_POST['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM tareas WHERE id = :id");
        $stmt->execute([':id' => (int) $id]);

        echo json_encode(['exito' => true]);
        exit;
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['exito' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

http_response_code(400);
echo json_encode(['exito' => false, 'error' => 'ID inválido']);
?>