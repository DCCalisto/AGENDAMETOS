<?php
// models/Empresa.php
require_once 'config/database.php';

class Empresa {
    private $conn;
    private $table_name = "empresas";

    public $id;
    public $nome;
    public $cnpj;
    public $telefone;
    public $email;
    public $endereco;
    public $cidade;
    public $estado;
    public $senha;
    public $plano;
    public $status_assinatura;
    public $valor_plano;
    public $metodo_pagamento;
    public $dados_pagamento;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Cadastrar empresa
    public function cadastrar() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET nome=:nome, cnpj=:cnpj, telefone=:telefone, email=:email,
                      endereco=:endereco, cidade=:cidade, estado=:estado, senha=:senha,
                      plano=:plano, valor_plano=:valor_plano, metodo_pagamento=:metodo_pagamento,
                      dados_pagamento=:dados_pagamento, status_assinatura='ativo',
                      proximo_cobranca=:proximo_cobranca";

        $stmt = $this->conn->prepare($query);

        // Sanitizar dados
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->cnpj = htmlspecialchars(strip_tags($this->cnpj));
        $this->telefone = htmlspecialchars(strip_tags($this->telefone));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->senha = password_hash($this->senha, PASSWORD_DEFAULT);

        // Calcular próxima cobrança (30 dias)
        $proximo_cobranca = date('Y-m-d', strtotime('+30 days'));

        // Bind dos parâmetros
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":cnpj", $this->cnpj);
        $stmt->bindParam(":telefone", $this->telefone);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":endereco", $this->endereco);
        $stmt->bindParam(":cidade", $this->cidade);
        $stmt->bindParam(":estado", $this->estado);
        $stmt->bindParam(":senha", $this->senha);
        $stmt->bindParam(":plano", $this->plano);
        $stmt->bindParam(":valor_plano", $this->valor_plano);
        $stmt->bindParam(":metodo_pagamento", $this->metodo_pagamento);
        $stmt->bindParam(":dados_pagamento", $this->dados_pagamento);
        $stmt->bindParam(":proximo_cobranca", $proximo_cobranca);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Login
    public function login($email, $senha) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($senha, $row['senha'])) {
                return $row;
            }
        }
        return false;
    }

    // Buscar empresa por ID
    public function buscarPorId($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Atualizar dados da empresa
    public function atualizar() {
        $query = "UPDATE " . $this->table_name . "
                  SET nome=:nome, telefone=:telefone, endereco=:endereco,
                      cidade=:cidade, estado=:estado
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->telefone = htmlspecialchars(strip_tags($this->telefone));
        $this->endereco = htmlspecialchars(strip_tags($this->endereco));

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":telefone", $this->telefone);
        $stmt->bindParam(":endereco", $this->endereco);
        $stmt->bindParam(":cidade", $this->cidade);
        $stmt->bindParam(":estado", $this->estado);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // Verificar status da assinatura
    public function verificarAssinatura($empresa_id) {
        $query = "SELECT status_assinatura, proximo_cobranca FROM " . $this->table_name . "
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $empresa_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($result) {
            // Verificar se assinatura expirou
            if($result['status_assinatura'] == 'ativo' && 
               strtotime($result['proximo_cobranca']) < time()) {
                $this->desativarAssinatura($empresa_id);
                return false;
            }
            return $result['status_assinatura'] == 'ativo';
        }
        return false;
    }

    private function desativarAssinatura($empresa_id) {
        $query = "UPDATE " . $this->table_name . " SET status_assinatura = 'inativo' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $empresa_id);
        $stmt->execute();
    }
}
?>