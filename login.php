<?php
// api/login.php - CORRIGIDO
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Desabilitar exibição de erros
ini_set('display_errors', 0);
error_reporting(E_ALL);

try {
    // Caminho absoluto
    require_once __DIR__ . '/../models/Usuario.php';
    
    // Pegar dados do POST
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    
    if (!$data) {
        echo json_encode(["success" => false, "message" => "Dados não fornecidos"]);
        exit;
    }
    
    if (!isset($data['email']) || !isset($data['senha']) || !isset($data['tipo'])) {
        echo json_encode(["success" => false, "message" => "Preencha todos os campos"]);
        exit;
    }
    
    $usuario = new Usuario();
    $result = $usuario->login($data['email'], $data['senha'], $data['tipo']);
    
    echo json_encode($result);
    
} catch (Exception $e) {
    error_log("Erro no login: " . $e->getMessage());
    echo json_encode([
        "success" => false, 
        "message" => "Erro interno no servidor"
    ]);
}
?>