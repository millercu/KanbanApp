<?php
// api/crear_tarea.php

require_once '../config/db.php';

// Verificar que la solicitud se realice mediante el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Obtener y limpiar los campos del formulario
    $titulo = trim($_POST['titulo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    // Validar que el título sea obligatorio
    if (!empty($titulo)) {
        try {
            // Consulta preparada para insertar la tarea con estado por defecto 'pendiente'
            $sql = "INSERT INTO tareas (titulo, descripcion, estado) VALUES (:titulo, :descripcion, 'pendiente')";
            $stmt = $pdo->prepare($sql);
            
            // Ejecutar la inserción vinculando los parámetros
            $stmt->execute([
                ':titulo'      => $titulo,
                ':descripcion' => !empty($descripcion) ? $descripcion : null
            ]);
        } catch (PDOException $e) {
            die("Error al guardar la tarea: " . $e->getMessage());
        }
    }
}

// Redirigir al usuario de vuelta a la vista principal del tablero
header('Location: ../index.php');
exit;
?>