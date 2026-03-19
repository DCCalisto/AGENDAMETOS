<?php
// api/listar_servicos.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/Database.php';

$database = new Database();
$conn = $database->getConnection();

if (isset($_GET['empresa_id'])) {
    $empresa_id = $_GET['empresa_id'];
    
    $query = "SELECT s.*, u.nome as empresa_nome 
              FROM servicos s
              JOIN usuarios u ON s.empresa_id = u.id
              WHERE s.empresa_id = :empresa_id AND s.ativo = 1
              ORDER BY s.nome";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":empresa_id", $empresa_id);
} else {
    $query = "SELECT s.*, u.nome as empresa_nome 
              FROM servicos s
              JOIN usuarios u ON s.empresa_id = u.id
              WHERE s.ativo = 1
              ORDER BY u.nome, s.nome";
    
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "data" => $servicos
]);
?>