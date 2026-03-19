<?php
// criar_usuarios.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>➕ CRIAR USUÁRIOS DE TESTE</h1>";

require_once 'config/Database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Verificar usuários existentes
    $query = "SELECT tipo, COUNT(*) as total FROM usuarios GROUP BY tipo";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $existentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Usuários existentes:</h2>";
    echo "<ul>";
    foreach ($existentes as $tipo) {
        echo "<li>{$tipo['tipo']}: {$tipo['total']} usuário(s)</li>";
    }
    echo "</ul>";
    
    // Hash da senha 123456
    $hash_senha = password_hash('123456', PASSWORD_DEFAULT);
    
    echo "<h2>Criando usuários de teste...</h2>";
    
    // Array com usuários para criar
    $usuarios = [
        // Empresa
        [
            'tipo' => 'empresa',
            'nome' => 'Salão Beleza & Estilo',
            'email' => 'contato@belezaestilo.com',
            'senha' => $hash_senha,
            'telefone' => '(11) 99999-9999',
            'cnpj' => '12.345.678/0001-90',
            'endereco' => 'Rua das Flores, 123 - São Paulo, SP',
            'plano' => 'profissional',
            'status_assinatura' => 'ativo'
        ],
        // Clientes
        [
            'tipo' => 'cliente',
            'nome' => 'Maria Silva',
            'email' => 'maria@email.com',
            'senha' => $hash_senha,
            'telefone' => '(11) 98888-7777'
        ],
        [
            'tipo' => 'cliente',
            'nome' => 'João Santos',
            'email' => 'joao@email.com',
            'senha' => $hash_senha,
            'telefone' => '(11) 97777-6666'
        ],
        [
            'tipo' => 'cliente',
            'nome' => 'Ana Oliveira',
            'email' => 'ana@email.com',
            'senha' => $hash_senha,
            'telefone' => '(11) 96666-5555'
        ]
    ];
    
    foreach ($usuarios as $user) {
        // Verificar se já existe
        $check = "SELECT id FROM usuarios WHERE email = :email";
        $stmt_check = $conn->prepare($check);
        $stmt_check->bindParam(":email", $user['email']);
        $stmt_check->execute();
        
        if ($stmt_check->rowCount() == 0) {
            // Montar query de inserção
            if ($user['tipo'] == 'empresa') {
                $query = "INSERT INTO usuarios 
                         (tipo, nome, email, senha, telefone, cnpj, endereco, plano, status_assinatura, status) 
                         VALUES 
                         (:tipo, :nome, :email, :senha, :telefone, :cnpj, :endereco, :plano, :status_assinatura, 'ativo')";
                
                $stmt = $conn->prepare($query);
                $stmt->bindParam(":cnpj", $user['cnpj']);
                $stmt->bindParam(":endereco", $user['endereco']);
                $stmt->bindParam(":plano", $user['plano']);
                $stmt->bindParam(":status_assinatura", $user['status_assinatura']);
            } else {
                $query = "INSERT INTO usuarios 
                         (tipo, nome, email, senha, telefone, status) 
                         VALUES 
                         (:tipo, :nome, :email, :senha, :telefone, 'ativo')";
                
                $stmt = $conn->prepare($query);
            }
            
            // Bind dos parâmetros comuns
            $stmt->bindParam(":tipo", $user['tipo']);
            $stmt->bindParam(":nome", $user['nome']);
            $stmt->bindParam(":email", $user['email']);
            $stmt->bindParam(":senha", $user['senha']);
            $stmt->bindParam(":telefone", $user['telefone']);
            
            if ($stmt->execute()) {
                echo "<p style='color:green'>✅ Usuário criado: {$user['nome']} ({$user['email']})</p>";
            } else {
                echo "<p style='color:red'>❌ Erro ao criar: {$user['email']}</p>";
            }
        } else {
            echo "<p style='color:orange'>⚠️ Usuário já existe: {$user['email']}</p>";
        }
    }
    
    // Mostrar todos os usuários após criação
    echo "<h2>📋 Usuários no banco agora:</h2>";
    $query_all = "SELECT id, tipo, nome, email, telefone FROM usuarios ORDER BY tipo, nome";
    $stmt_all = $conn->prepare($query_all);
    $stmt_all->execute();
    $todos = $stmt_all->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Tipo</th><th>Nome</th><th>Email</th><th>Telefone</th></tr>";
    foreach ($todos as $user) {
        echo "<tr>";
        echo "<td>{$user['id']}</td>";
        echo "<td>{$user['tipo']}</td>";
        echo "<td>{$user['nome']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "<td>{$user['telefone']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h2>✅ Pronto! Agora tente fazer login:</h2>";
    echo "<ul>";
    echo "<li><strong>Master:</strong> admin@master.com / admin123</li>";
    echo "<li><strong>Empresa:</strong> contato@belezaestilo.com / 123456</li>";
    echo "<li><strong>Cliente:</strong> maria@email.com / 123456</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>Erro: " . $e->getMessage() . "</p>";
}
?>