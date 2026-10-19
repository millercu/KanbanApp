<?php
require_once '../config/db.php';
date_default_timezone_set('America/Bogota'); // Ajusta a tu zona horaria

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    
    // Si no envía fecha, toma la fecha y hora actual
    $fecha_limite = !empty($_POST['fecha_limite']) ? $_POST['fecha_limite'] : date('Y-m-d H:i:s');

    if (!empty($titulo)) {
        try {
            $sql = "INSERT INTO tareas (titulo, descripcion, fecha_limite, estado) 
                    VALUES (:titulo, :descripcion, :fecha_limite, 'pendiente')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':titulo'       => $titulo,
                ':descripcion'  => !empty($descripcion) ? $descripcion : null,
                ':fecha_limite' => $fecha_limite
            ]);
        } catch (PDOException $e) {
            die("Error al guardar la tarea: " . $e->getMessage());
        }
    }
}
header('Location: ../index.php');
exit;
?>