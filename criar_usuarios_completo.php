<?php
// criar_usuarios_completo.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>➕ CRIAR USUÁRIOS DE TESTE</h1>";

require_once 'config/Database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    echo "<p style='color:green'>✅ Conectado ao banco com sucesso!</p>";
    
    // Hash da senha 123456
    $hash_senha = password_hash('123456', PASSWORD_DEFAULT);
    
    echo "<p>Hash gerado: <code>$hash_senha</code></p>";
    
    // Verificar usuário master
    $check_master = "SELECT id FROM usuarios WHERE email = 'admin@master.com'";
    $stmt_master = $conn->query($check_master);
    
    if ($stmt_master->rowCount() == 0) {
        $hash_master = password_hash('admin123', PASSWORD_DEFAULT);
        $insert_master = "INSERT INTO usuarios (tipo, nome, email, senha, status, plano) 
                          VALUES ('master', 'Administrador Master', 'admin@master.com', '$hash_master', 'ativo', 'master')";
        $conn->exec($insert_master);
        echo "<p style='color:green'>✅ Usuário MASTER criado</p>";
    }
    
    // Array com usuários para criar
    $usuarios = [
        [
            'tipo' => 'empresa',
            'nome' => 'Salão Beleza & Estilo',
            'email' => 'contato@belezaestilo.com',
            'senha' => $hash_senha,
            'telefone' => '(11) 99999-9999',
            'cnpj' => '12.345.678/0001-90',
            'endereco' => 'Rua das Flores, 123',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'plano' => 'profissional',
            'status_assinatura' => 'ativo'
        ],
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
            if ($user['tipo'] == 'empresa') {
                $query = "INSERT INTO usuarios 
                         (tipo, nome, email, senha, telefone, cnpj, endereco, cidade, estado, plano, status_assinatura, status) 
                         VALUES 
                         (:tipo, :nome, :email, :senha, :telefone, :cnpj, :endereco, :cidade, :estado, :plano, :status_assinatura, 'ativo')";
                
                $stmt = $conn->prepare($query);
                $stmt->bindParam(":cnpj", $user['cnpj']);
                $stmt->bindParam(":endereco", $user['endereco']);
                $stmt->bindParam(":cidade", $user['cidade']);
                $stmt->bindParam(":estado", $user['estado']);
                $stmt->bindParam(":plano", $user['plano']);
                $stmt->bindParam(":status_assinatura", $user['status_assinatura']);
            } else {
                $query = "INSERT INTO usuarios 
                         (tipo, nome, email, senha, telefone, status) 
                         VALUES 
                         (:tipo, :nome, :email, :senha, :telefone, 'ativo')";
                
                $stmt = $conn->prepare($query);
            }
            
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
    
    // Mostrar todos os usuários
    echo "<h2>📋 USUÁRIOS NO BANCO:</h2>";
    $query_all = "SELECT id, tipo, nome, email, telefone, status FROM usuarios ORDER BY tipo, nome";
    $stmt_all = $conn->prepare($query_all);
    $stmt_all->execute();
    $todos = $stmt_all->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr style='background: #f0f0f0;'>
            <th>ID</th>
            <th>Tipo</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Status</th>
          </tr>";
    
    foreach ($todos as $user) {
        $cor = ($user['status'] == 'ativo') ? '#d4edda' : '#f8d7da';
        echo "<tr style='background: $cor'>";
        echo "<td>{$user['id']}</td>";
        echo "<td><strong>{$user['tipo']}</strong></td>";
        echo "<td>{$user['nome']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "<td>{$user['telefone']}</td>";
        echo "<td>{$user['status']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h2 style='color: green; margin-top: 30px;'>✅ SISTEMA PRONTO PARA USO!</h2>";
    echo "<div style='background: #e8f4f8; padding: 20px; border-radius: 10px;'>";
    echo "<h3>🔐 Credenciais de teste:</h3>";
    echo "<ul style='font-size: 16px;'>";
    echo "<li><strong>Master:</strong> admin@master.com / admin123</li>";
    echo "<li><strong>Empresa:</strong> contato@belezaestilo.com / 123456</li>";
    echo "<li><strong>Cliente:</strong> maria@email.com / 123456</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erro: " . $e->getMessage() . "</p>";
}
?>