<?php
// debug_login.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 DIAGNÓSTICO DE LOGIN</h1>";

require_once 'config/Database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // 1. Verificar conexão
    echo "<h2>✅ Conexão com banco: OK</h2>";
    
    // 2. Verificar se a tabela usuarios existe
    $query = "SHOW TABLES LIKE 'usuarios'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "<p style='color:green'>✅ Tabela 'usuarios' encontrada</p>";
    } else {
        echo "<p style='color:red'>❌ Tabela 'usuarios' NÃO encontrada</p>";
        exit;
    }
    
    // 3. Listar todos os usuários
    $query = "SELECT id, tipo, nome, email, senha FROM usuarios";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>📋 Usuários no banco:</h2>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Hash da Senha</th>
            <th>Status</th>
          </tr>";
    
    foreach ($usuarios as $user) {
        echo "<tr>";
        echo "<td>{$user['id']}</td>";
        echo "<td>{$user['tipo']}</td>";
        echo "<td>{$user['nome']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "<td><code>" . substr($user['senha'], 0, 30) . "...</code></td>";
        echo "<td>📌</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // 4. Testar verificação de senha para cada usuário
    echo "<h2>🔐 Teste de verificação de senha:</h2>";
    
    $senhas_teste = [
        'admin@master.com' => 'admin123',
        'contato@belezaestilo.com' => '123456',
        'maria@email.com' => '123456'
    ];
    
    foreach ($senhas_teste as $email => $senha_teste) {
        echo "<h3>Testando: $email</h3>";
        
        $query = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo "<p>Usuário encontrado: {$user['nome']}</p>";
            
            if (password_verify($senha_teste, $user['senha'])) {
                echo "<p style='color:green'>✅ Senha CORRETA para $email</p>";
            } else {
                echo "<p style='color:red'>❌ Senha INCORRETA para $email</p>";
                echo "<p>Tentativa: '$senha_teste'</p>";
                echo "<p>Hash armazenado: {$user['senha']}</p>";
                
                // Gerar novo hash para correção
                $novo_hash = password_hash($senha_teste, PASSWORD_DEFAULT);
                echo "<p>Novo hash sugerido: <code>$novo_hash</code></p>";
            }
        } else {
            echo "<p style='color:red'>❌ Usuário não encontrado: $email</p>";
        }
        echo "<hr>";
    }
    
    // 5. Oferecer opção de corrigir automaticamente
    echo "<h2>🛠️ CORREÇÃO AUTOMÁTICA</h2>";
    echo "<form method='POST'>";
    echo "<button type='submit' name='corrigir' style='padding:10px; background:#28a745; color:white; border:none; border-radius:5px; cursor:pointer;'>";
    echo "🔧 Corrigir hashes das senhas</button>";
    echo "</form>";
    
    if (isset($_POST['corrigir'])) {
        echo "<h3>Executando correção...</h3>";
        
        $correcoes = [
            ['email' => 'admin@master.com', 'senha' => 'admin123'],
            ['email' => 'contato@belezaestilo.com', 'senha' => '123456'],
            ['email' => 'maria@email.com', 'senha' => '123456'],
            ['email' => 'joao@email.com', 'senha' => '123456'],
            ['email' => 'ana@email.com', 'senha' => '123456']
        ];
        
        foreach ($correcoes as $correcao) {
            $novo_hash = password_hash($correcao['senha'], PASSWORD_DEFAULT);
            
            $query = "UPDATE usuarios SET senha = :senha WHERE email = :email";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(":senha", $novo_hash);
            $stmt->bindParam(":email", $correcao['email']);
            
            if ($stmt->execute()) {
                echo "<p style='color:green'>✅ Senha atualizada para: {$correcao['email']}</p>";
            } else {
                echo "<p style='color:red'>❌ Erro ao atualizar: {$correcao['email']}</p>";
            }
        }
        
        echo "<p style='color:green; font-weight:bold;'>✅ Correção concluída! Tente fazer login novamente.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erro: " . $e->getMessage() . "</p>";
}
?>