<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
    exit();
}

require 'conexion.php';

// Recolección y saneamiento de datos
$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);

// Validación
if ($id === false || $id <= 0) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "ID de producto inválido."]);
    exit();
}

try {
    $sql = "DELETE FROM productos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => true, "message" => "Producto ID {$id} eliminado con éxito."]);
    } else {
        echo json_encode(["success" => false, "message" => "No se encontró el producto para eliminar."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error al eliminar producto: " . $e->getMessage()]);
}
?>