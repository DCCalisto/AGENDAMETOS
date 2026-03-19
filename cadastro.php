<?php
// api/cadastro.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../models/Usuario.php';

$usuario = new Usuario();
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Dados não fornecidos"]);
    exit;
}

// Validar campos obrigatórios comuns
if (!isset($data['tipo']) || !isset($data['nome']) || !isset($data['email']) || 
    !isset($data['senha']) || !isset($data['telefone'])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Preencha todos os campos obrigatórios"]);
    exit;
}

// Validar senha
if (strlen($data['senha']) < 6) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "A senha deve ter pelo menos 6 caracteres"]);
    exit;
}

// Validar campos específicos para empresa
if ($data['tipo'] === 'empresa') {
    if (!isset($data['cnpj']) || !isset($data['endereco'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Preencha todos os dados da empresa"]);
        exit;
    }
}

$result = $usuario->cadastrar($data);

if ($result['success']) {
    http_response_code(201);
    echo json_encode($result);
} else {
    http_response_code(400);
    echo json_encode($result);
}
?>