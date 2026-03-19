<?php
// gerar_hashes.php
echo "<h1>🔐 GERADOR DE HASHES DE SENHA</h1>";

$senhas = [
    'admin123' => 'Master',
    '123456' => 'Padrão'
];

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Descrição</th><th>Senha</th><th>Hash (copie e use no SQL)</th></tr>";

foreach ($senhas as $senha => $descricao) {
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    echo "<tr>";
    echo "<td><strong>$descricao</strong></td>";
    echo "<td>$senha</td>";
    echo "<td><code>$hash</code></td>";
    echo "</tr>";
}
echo "</table>";

echo "<h2>📋 SQL para atualizar as senhas:</h2>";
echo "<pre>";
echo "-- Atualizar senha do master\n";
echo "UPDATE usuarios SET senha = 'COLOCAR_HASH_AQUI' WHERE email = 'admin@master.com';\n\n";
echo "-- Atualizar senha da empresa\n";
echo "UPDATE usuarios SET senha = 'COLOCAR_HASH_AQUI' WHERE email = 'contato@belezaestilo.com';\n\n";
echo "-- Atualizar senha dos clientes\n";
echo "UPDATE usuarios SET senha = 'COLOCAR_HASH_AQUI' WHERE tipo = 'cliente';\n";
echo "</pre>";

// Teste de verificação
echo "<h2>✅ Teste de verificação:</h2>";
$testes = [
    ['senha' => 'admin123', 'hash' => password_hash('admin123', PASSWORD_DEFAULT)],
    ['senha' => '123456', 'hash' => password_hash('123456', PASSWORD_DEFAULT)]
];

foreach ($testes as $teste) {
    if (password_verify($teste['senha'], $teste['hash'])) {
        echo "<p style='color:green'>✓ Senha '{$teste['senha']}' OK</p>";
    }
}
?>