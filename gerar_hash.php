<?php
// gerar_hashes.php
echo "=== GERADOR DE HASHES PARA O SISTEMA ===\n\n";

// Senha do master
$senha_master = 'admin123';
$hash_master = password_hash($senha_master, PASSWORD_DEFAULT);
echo "MASTER:\n";
echo "Senha: $senha_master\n";
echo "Hash: $hash_master\n\n";

// Senha padrão para testes
$senha_padrao = '123456';
$hash_padrao = password_hash($senha_padrao, PASSWORD_DEFAULT);
echo "PADRÃO (para clientes/empresas):\n";
echo "Senha: $senha_padrao\n";
echo "Hash: $hash_padrao\n\n";

// Teste de verificação
echo "=== TESTE DE VERIFICAÇÃO ===\n";
if (password_verify('admin123', $hash_master)) {
    echo "✓ Hash master OK\n";
} else {
    echo "✗ Hash master com problema\n";
}

if (password_verify('123456', $hash_padrao)) {
    echo "✓ Hash padrão OK\n";
} else {
    echo "✗ Hash padrão com problema\n";
}
?>