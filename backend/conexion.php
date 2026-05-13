<?php
// Usamos la IP directa para evitar problemas de DNS en Windows
$host = "127.0.0.1"; 
$user = "root";
$password = ""; 
$db_name = "mielylimon_db";
$port = "3306"; // Puerto por defecto de MySQL

try {
    // Agregamos el puerto a la cadena de conexión
    $dsn = "mysql:host=$host;port=$port;dbname=$db_name;charset=utf8";
    
    $pdo = new PDO($dsn, $user, $password);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    header('Content-Type: application/json'); 
    http_response_code(500);
    echo json_encode([
        "success" => false, 
        "message" => "Error SQL: " . $e->getMessage()
    ]);
    exit();
}
?>