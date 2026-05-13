<?php
// Desactivar errores visibles para no romper el JSON
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

// Permitir solo peticiones POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
    exit();
}

try {
    require 'conexion.php';

    // Validación de Entrada
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    if (!$id || !$cantidad || $cantidad <= 0) {
        throw new Exception("Datos inválidos. ID y cantidad positiva requeridos.");
    }

    // Actualización directa
    $sql = "UPDATE productos SET stock = stock + :cantidad WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    
    $stmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Stock actualizado correctamente."]);
    } else {
        throw new Exception("No se pudo actualizar la base de datos.");
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>