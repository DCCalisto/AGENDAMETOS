<?php
// models/Usuario.php
require_once 'config/Database.php';

class Usuario {
    private $conn;
    private $table_name = "usuarios";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($email, $senha, $tipo) {
        try {
            // Master continua igual
            if ($tipo === 'master') {
                if ($email === 'admin@master.com' && $senha === 'admin123') {
                    return [
                        'success' => true,
                        'data' => [
                            'id' => 'master',
                            'nome' => 'Administrador Master',
                            'email' => $email,
                            'tipo' => 'master',
                            'redirect' => 'master-dashboard.html'
                        ]
                    ];
                }
                return ['success' => false, 'message' => 'Credenciais master inválidas'];
            }

            // Buscar usuário no banco
            $query = "SELECT * FROM " . $this->table_name . " 
                      WHERE email = :email AND tipo = :tipo AND status = 'ativo'
                      LIMIT 1";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":tipo", $tipo);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Verificar senha
                if (password_verify($senha, $row['senha'])) {
                    // Atualizar último login
                    $this->atualizarUltimoLogin($row['id']);
                    
                    // Determinar redirecionamento
                    $redirect = ($tipo === 'cliente') ? 'cliente-dashboard.html' : 'empresa-dashboard.html';
                    
                    return [
                        'success' => true,
                        'data' => [
                            'id' => $row['id'],
                            'nome' => $row['nome'],
                            'email' => $row['email'],
                            'tipo' => $row['tipo'],
                            'telefone' => $row['telefone'],
                            'redirect' => $redirect
                        ]
                    ];
                } else {
                    // Debug - podemos remover depois
                    error_log("Senha incorreta para: $email");
                }
            } else {
                error_log("Usuário não encontrado: $email, tipo: $tipo");
            }
            
            return ['success' => false, 'message' => 'E-mail ou senha inválidos'];
            
        } catch (Exception $e) {
            error_log("Erro no login: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erro no servidor'];
        }
    }

    private function atualizarUltimoLogin($id) {
        try {
            $query = "UPDATE " . $this->table_name . " SET ultimo_login = NOW() WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();
        } catch (Exception $e) {
            error_log("Erro ao atualizar último login: " . $e->getMessage());
        }
    }
}
?>