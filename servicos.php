<?php
// models/Servico.php
require_once __DIR__ . '/../config/Database.php';

class Servico {
    private $conn;
    private $table_name = "servicos";

    public $id;
    public $empresa_id;
    public $nome;
    public $descricao;
    public $duracao;
    public $valor;
    public $ativo;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Listar serviços por empresa
    public function listarPorEmpresa($empresa_id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " 
                     WHERE empresa_id = :empresa_id AND ativo = 1
                     ORDER BY nome";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":empresa_id", $empresa_id);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            error_log("Erro ao listar serviços: " . $e->getMessage());
            return [];
        }
    }

    // Buscar serviço por ID
    public function buscarPorId($id, $empresa_id) {
        try {
            $query = "SELECT * FROM " . $this->table_name . " 
                     WHERE id = :id AND empresa_id = :empresa_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->bindParam(":empresa_id", $empresa_id);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            error_log("Erro ao buscar serviço: " . $e->getMessage());
            return null;
        }
    }

    // Criar serviço
    public function criar() {
        try {
            $query = "INSERT INTO " . $this->table_name . "
                     (empresa_id, nome, descricao, duracao, valor)
                     VALUES
                     (:empresa_id, :nome, :descricao, :duracao, :valor)";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(":empresa_id", $this->empresa_id);
            $stmt->bindParam(":nome", $this->nome);
            $stmt->bindParam(":descricao", $this->descricao);
            $stmt->bindParam(":duracao", $this->duracao);
            $stmt->bindParam(":valor", $this->valor);
            
            return $stmt->execute();
        } catch(Exception $e) {
            error_log("Erro ao criar serviço: " . $e->getMessage());
            return false;
        }
    }

    // Atualizar serviço
    public function atualizar() {
        try {
            $query = "UPDATE " . $this->table_name . "
                     SET nome = :nome, descricao = :descricao, 
                         duracao = :duracao, valor = :valor, ativo = :ativo
                     WHERE id = :id AND empresa_id = :empresa_id";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":empresa_id", $this->empresa_id);
            $stmt->bindParam(":nome", $this->nome);
            $stmt->bindParam(":descricao", $this->descricao);
            $stmt->bindParam(":duracao", $this->duracao);
            $stmt->bindParam(":valor", $this->valor);
            $stmt->bindParam(":ativo", $this->ativo);
            
            return $stmt->execute();
        } catch(Exception $e) {
            error_log("Erro ao atualizar serviço: " . $e->getMessage());
            return false;
        }
    }

    // Deletar serviço
    public function deletar($id, $empresa_id) {
        try {
            $query = "DELETE FROM " . $this->table_name . " 
                     WHERE id = :id AND empresa_id = :empresa_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->bindParam(":empresa_id", $empresa_id);
            
            return $stmt->execute();
        } catch(Exception $e) {
            error_log("Erro ao deletar serviço: " . $e->getMessage());
            return false;
        }
    }
}
?>