<?php
// middleware/Auth.php
require_once '../vendor/autoload.php'; // Se usar Composer para JWT

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth {
    private $secret_key = "sua_chave_secreta_aqui_mude_isto";
    
    public function gerarToken($usuario_id, $tipo, $empresa_id = null) {
        $payload = [
            "iss" => "http://seusite.com",
            "aud" => "http://seusite.com",
            "iat" => time(),
            "exp" => time() + (60 * 60 * 24), // 24 horas
            "data" => [
                "usuario_id" => $usuario_id,
                "tipo" => $tipo,
                "empresa_id" => $empresa_id
            ]
        ];
        
        return JWT::encode($payload, $this->secret_key, 'HS256');
    }
    
    public function verificarToken() {
        $headers = getallheaders();
        
        if(!isset($headers['Authorization'])) {
            return false;
        }
        
        $auth_header = $headers['Authorization'];
        $token = str_replace('Bearer ', '', $auth_header);
        
        try {
            $decoded = JWT::decode($token, new Key($this->secret_key, 'HS256'));
            return $decoded->data;
        } catch(Exception $e) {
            return false;
        }
    }
    
    public function verificarEmpresa() {
        $dados = $this->verificarToken();
        
        if(!$dados || $dados->tipo !== 'empresa') {
            return false;
        }
        
        return $dados->empresa_id;
    }
}
?>