<?php
// Desactivar visualización de errores en el output (para no romper el JSON)
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

try {
    // Incluir la conexión que YA SABEMOS que funciona
    require 'conexion.php';
    
    // Consulta simple
    $stmt = $pdo->query("SELECT id, nombre, stock, precio FROM productos ORDER BY id DESC");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Enviar respuesta limpia
    echo json_encode([
        "success" => true, 
        "data" => $productos
    ]);

} catch (Exception $e) {
    // Si falla, enviar error en formato JSON válido
    http_response_code(500);
    echo json_encode([
        "success" => false, 
        "message" => "Error al leer productos: " . $e->getMessage()
    ]);
}
?>