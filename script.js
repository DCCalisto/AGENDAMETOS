// script.js - Versão com autenticação

// Variáveis globais
let agendamentos = [];
let empresas = [];
let usuarioLogado = null;

// Verificar autenticação ao carregar a página
document.addEventListener('DOMContentLoaded', () => {
    verificarAutenticacao();
});

function verificarAutenticacao() {
    // Mostrar loading
    document.getElementById('loading').style.display = 'block';
    document.getElementById('mainContent').style.display = 'none';
    
    // Verificar se usuário está logado
    const usuario = localStorage.getItem('usuarioLogado');
    const token = localStorage.getItem('token');
    
    if (!usuario || !token) {
        // Usuário não está logado
        document.getElementById('loading').style.display = 'none';
        document.getElementById('loginRequiredModal').style.display = 'flex';
        return;
    }
    
    try {
        usuarioLogado = JSON.parse(usuario);
        
        // Validar token com o backend
        validarToken(token).then(valido => {
            if (valido) {
                // Usuário autenticado
                document.getElementById('loading').style.display = 'none';
                document.getElementById('mainContent').style.display = 'block';
                document.getElementById('loginRequiredModal').style.display = 'none';
                
                // Atualizar interface com dados do usuário
                atualizarUserStatus();
                
                // Carregar dados
                carregarEmpresas();
                carregarAgendamentosDoCliente();
                
                // Definir data mínima como hoje
                const hoje = new Date().toISOString().split('T')[0];
                document.getElementById('data').min = hoje;
                
                // Preencher nome do usuário
                document.getElementById('nome').value = usuarioLogado.nome;
            } else {
                // Token inválido
                logout();
            }
        });
    } catch (e) {
        console.error('Erro ao carregar usuário:', e);
        logout();
    }
}

async function validarToken(token) {
    try {
        const response = await fetch('http://localhost/agendamento/api/validar-token.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            }
        });
        
        const result = await response.json();
        return result.success === true;
    } catch (error) {
        console.error('Erro ao validar token:', error);
        return false;
    }
}

function atualizarUserStatus() {
    const userStatus = document.getElementById('userStatus');
    
    userStatus.innerHTML = `
        <div class="user-info" onclick="verPerfil()">
            <i class="fa-solid fa-circle-user"></i>
            <span>${usuarioLogado.nome}</span>
        </div>
        <button class="logout-btn" onclick="logout()" title="Sair">
            <i class="fa-solid fa-sign-out-alt"></i>
        </button>
    `;
}

function logout() {
    if (confirm('Deseja realmente sair?')) {
        localStorage.removeItem('usuarioLogado');
        localStorage.removeItem('token');
        window.location.href = 'login.html';
    }
}

function verPerfil() {
    // Redirecionar para página de perfil (se existir)
    // window.location.href = 'perfil-cliente.html';
    alert('Página de perfil em desenvolvimento');
}

async function carregarEmpresas() {
    try {
        const response = await fetch('http://localhost/agendamento/api/empresas.php');
        const result = await response.json();
        
        if (result.success) {
            empresas = result.data;
            
            const selectEmpresa = document.getElementById('empresa');
            selectEmpresa.innerHTML = '<option value="">Selecione uma empresa</option>';
            
            empresas.forEach(empresa => {
                const option = document.createElement('option');
                option.value = empresa.id;
                option.textContent = empresa.nome;
                option.dataset.servicos = JSON.stringify(empresa.servicos || []);
                selectEmpresa.appendChild(option);
            });
        } else {
            mostrarMensagem('Erro ao carregar empresas', 'erro');
        }
    } catch (error) {
        console.error('Erro ao carregar empresas:', error);
        mostrarMensagem('Erro de conexão com o servidor', 'erro');
    }
}

async function carregarServicosEmpresa() {
    const selectEmpresa = document.getElementById('empresa');
    const selectServico = document.getElementById('servico');
    const infoServico = document.getElementById('info-servico');
    const resumoAgendamento = document.getElementById('resumo-agendamento');
    
    const empresaId = selectEmpresa.value;
    
    if (!empresaId) {
        selectServico.style.display = 'none';
        infoServico.style.display = 'none';
        resumoAgendamento.style.display = 'none';
        return;
    }
    
    try {
        const response = await fetch(`http://localhost/agendamento/api/servicos.php?empresa_id=${empresaId}`);
        const result = await response.json();
        
        if (result.success) {
            selectServico.innerHTML = '<option value="">Selecione um serviço</option>';
            
            result.data.forEach(servico => {
                const option = document.createElement('option');
                option.value = servico.id;
                option.textContent = `${servico.nome} - R$ ${servico.valor} (${servico.duracao} min)`;
                option.dataset.servico = JSON.stringify(servico);
                selectServico.appendChild(option);
            });
            
            selectServico.style.display = 'block';
            infoServico.style.display = 'none';
            resumoAgendamento.style.display = 'none';
        }
    } catch (error) {
        console.error('Erro ao carregar serviços:', error);
        mostrarMensagem('Erro ao carregar serviços', 'erro');
    }
}

function atualizarPrecoDuracao() {
    const selectServico = document.getElementById('servico');
    const infoServico = document.getElementById('info-servico');
    
    if (!selectServico.value) {
        infoServico.style.display = 'none';
        return;
    }
    
    const selectedOption = selectServico.options[selectServico.selectedIndex];
    const servico = JSON.parse(selectedOption.dataset.servico);
    
    document.getElementById('duracao-servico').textContent = `${servico.duracao} minutos`;
    document.getElementById('valor-servico').textContent = `R$ ${parseFloat(servico.valor).toFixed(2)}`;
    infoServico.style.display = 'block';
    
    atualizarResumo();
}

function atualizarResumo() {
    const selectEmpresa = document.getElementById('empresa');
    const selectServico = document.getElementById('servico');
    const resumoAgendamento = document.getElementById('resumo-agendamento');
    
    if (!selectEmpresa.value || !selectServico.value) {
        resumoAgendamento.style.display = 'none';
        return;
    }
    
    const empresa = empresas.find(e => e.id == selectEmpresa.value);
    const servico = JSON.parse(selectServico.options[selectServico.selectedIndex].dataset.servico);
    
    document.getElementById('resumo-empresa').textContent = empresa.nome;
    document.getElementById('resumo-servico').textContent = servico.nome;
    document.getElementById('resumo-valor').textContent = `R$ ${parseFloat(servico.valor).toFixed(2)}`;
    document.getElementById('resumo-tempo').textContent = `${servico.duracao} minutos`;
    
    resumoAgendamento.style.display = 'block';
}

async function agenda() {
    // Verificar se usuário está logado
    if (!usuarioLogado) {
        mostrarMensagem('Faça login para agendar', 'erro');
        return;
    }
    
    // Pegar valores
    const empresaId = document.getElementById('empresa').value;
    const servicoSelect = document.getElementById('servico');
    const data = document.getElementById('data').value;
    const hora = document.getElementById('hora').value;
    
    // Validações
    if (!empresaId) {
        mostrarMensagem('Selecione uma empresa', 'erro');
        return;
    }
    
    if (!servicoSelect.value) {
        mostrarMensagem('Selecione um serviço', 'erro');
        return;
    }
    
    if (!data || !hora) {
        mostrarMensagem('Selecione data e hora', 'erro');
        return;
    }
    
    const servico = JSON.parse(servicoSelect.options[servicoSelect.selectedIndex].dataset.servico);
    
    // Validar data futura
    const dataAgendamento = new Date(data + 'T' + hora);
    if (dataAgendamento < new Date()) {
        mostrarMensagem('Não é possível agendar para datas passadas', 'erro');
        return;
    }
    
    // Preparar dados para envio
    const agendamento = {
        cliente_id: usuarioLogado.id,
        empresa_id: empresaId,
        servico_id: servico.id,
        data: data,
        hora: hora,
        valor: servico.valor
    };
    
    try {
        const response = await fetch('http://localhost/agendamento/api/agendamentos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            body: JSON.stringify(agendamento)
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Limpar campos
            document.getElementById('empresa').value = '';
            document.getElementById('servico').value = '';
            document.getElementById('data').value = '';
            document.getElementById('hora').value = '';
            document.getElementById('info-servico').style.display = 'none';
            document.getElementById('resumo-agendamento').style.display = 'none';
            document.getElementById('servico').style.display = 'none';
            
            // Recarregar agendamentos
            carregarAgendamentosDoCliente();
            
            mostrarMensagem('✅ Agendamento confirmado!');
        } else {
            mostrarMensagem(result.message || 'Erro ao agendar', 'erro');
        }
    } catch (error) {
        console.error('Erro ao agendar:', error);
        mostrarMensagem('Erro de conexão com o servidor', 'erro');
    }
}

async function carregarAgendamentosDoCliente() {
    if (!usuarioLogado) return;
    
    try {
        const response = await fetch(`http://localhost/agendamento/api/agendamentos.php?cliente_id=${usuarioLogado.id}`, {
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            agendamentos = result.data;
            atualizarListaAgendamentos();
        }
    } catch (error) {
        console.error('Erro ao carregar agendamentos:', error);
    }
}

function atualizarListaAgendamentos() {
    const lista = document.getElementById('lista-agendamentos');
    
    if (!lista) return;
    
    lista.innerHTML = '';
    
    if (agendamentos.length === 0) {
        lista.innerHTML = '<p class="mensagem-vazia"><i class="fa-regular fa-calendar-xmark"></i> Nenhum agendamento encontrado.</p>';
        return;
    }
    
    // Ordenar por data/hora
    agendamentos.sort((a, b) => {
        const dataA = new Date(a.data + 'T' + a.hora);
        const dataB = new Date(b.data + 'T' + b.hora);
        return dataA - dataB;
    });
    
    agendamentos.forEach(ag => {
        const item = document.createElement('div');
        item.className = 'item-agendamento';
        
        const statusClass = ag.status === 'confirmado' ? 'status' : 'status pendente';
        const statusText = ag.status === 'confirmado' ? 'Confirmado' : 'Pendente';
        
        item.innerHTML = `
            <div class="info-agendamento">
                <span class="empresa-badge">${ag.empresa_nome}</span>
                <strong>${ag.servico_nome}</strong>
                <div class="data-hora">
                    <i class="fa-regular fa-calendar"></i> ${formatarData(ag.data)}
                    <i class="fa-regular fa-clock" style="margin-left: 10px;"></i> ${ag.hora}
                </div>
                <div class="data-hora" style="margin-top: 5px;">
                    <i class="fa-solid fa-tag"></i> R$ ${parseFloat(ag.valor).toFixed(2)}
                </div>
            </div>
            <span class="${statusClass}">${statusText}</span>
            <button onclick="verDetalhes(${ag.id})" class="btn-cancelar" style="color: #667eea;">
                <i class="fa-regular fa-eye"></i>
            </button>
            ${ag.status === 'pendente' ? `
                <button onclick="cancelarAgendamento(${ag.id})" class="btn-cancelar">
                    <i class="fa-regular fa-trash-can"></i>
                </button>
            ` : ''}
        `;
        
        lista.appendChild(item);
    });
}

function formatarData(data) {
    if (!data) return '';
    const [ano, mes, dia] = data.split('-');
    return `${dia}/${mes}/${ano}`;
}

function verDetalhes(id) {
    const agendamento = agendamentos.find(ag => ag.id === id);
    
    if (!agendamento) return;
    
    const modal = document.getElementById('modal-detalhes');
    const modalBody = document.getElementById('modal-body');
    
    modalBody.innerHTML = `
        <p><strong>Empresa:</strong> ${agendamento.empresa_nome}</p>
        <p><strong>Serviço:</strong> ${agendamento.servico_nome}</p>
        <p><strong>Descrição:</strong> ${agendamento.servico_descricao || 'Sem descrição'}</p>
        <p><strong>Duração:</strong> ${agendamento.servico_duracao} minutos</p>
        <p><strong>Valor:</strong> R$ ${parseFloat(agendamento.valor).toFixed(2)}</p>
        <p><strong>Data:</strong> ${formatarData(agendamento.data)}</p>
        <p><strong>Hora:</strong> ${agendamento.hora}</p>
        <p><strong>Status:</strong> <span class="status-badge ${agendamento.status}">${agendamento.status}</span></p>
        <p><strong>Agendado em:</strong> ${new Date(agendamento.created_at).toLocaleString()}</p>
    `;
    
    modal.classList.add('active');
}

async function cancelarAgendamento(id) {
    if (!confirm('Deseja realmente cancelar este agendamento?')) return;
    
    try {
        const response = await fetch('http://localhost/agendamento/api/agendamentos.php', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            body: JSON.stringify({ id: id })
        });
        
        const result = await response.json();
        
        if (result.success) {
            carregarAgendamentosDoCliente();
            mostrarMensagem('❌ Agendamento cancelado!');
        } else {
            mostrarMensagem(result.message || 'Erro ao cancelar', 'erro');
        }
    } catch (error) {
        console.error('Erro ao cancelar:', error);
        mostrarMensagem('Erro de conexão', 'erro');
    }
}

function fecharModal() {
    document.getElementById('modal-detalhes').classList.remove('active');
}

function mostrarMensagem(texto, tipo = 'sucesso') {
    const mensagem = document.createElement('div');
    mensagem.className = 'mensagem-sucesso';
    mensagem.textContent = texto;
    
    if (tipo === 'erro') {
        mensagem.style.background = 'linear-gradient(135deg, #dc3545, #c82333)';
    }
    
    document.body.appendChild(mensagem);
    
    setTimeout(() => {
        mensagem.remove();
    }, 3000);
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    const modal = document.getElementById('modal-detalhes');
    if (event.target == modal) {
        modal.classList.remove('active');
    }
}

// Adicionar listeners para atualizar resumo
document.getElementById('data').addEventListener('change', atualizarResumo);
document.getElementById('hora').addEventListener('change', atualizarResumo);

// Verificar se usuário está logado
document.addEventListener('DOMContentLoaded', () => {
    const usuario = localStorage.getItem('usuarioLogado');
    
    if (!usuario) {
        // Redirecionar para login se não estiver logado
        window.location.href = 'index.html';
        return;
    }
    
    const userData = JSON.parse(usuario);
    document.getElementById('userNameDisplay').textContent = userData.nome;
});

function logout() {
    localStorage.removeItem('usuarioLogado');
    window.location.href = 'index.html';
}

function verPerfil() {
    // Abrir modal de perfil ou redirecionar
    alert('Perfil do usuário');
}
// Adicione esta constante no início do script
const MASTER_CREDENTIALS = {
    email: 'admin@master.com',
    senha: 'admin123',
    nome: 'Administrador Master'
};

async function handleLogin(event) {
    event.preventDefault();
    
    const tipo = document.getElementById('loginTipo').value;
    const email = document.getElementById('loginEmail').value;
    const senha = document.getElementById('loginSenha').value;
    
    console.log('Dados do formulário:', { tipo, email, senha }); // Para debug
    
    if (!email || !senha) {
        mostrarMensagem('erro', 'Preencha todos os campos!', 'loginMensagem');
        return;
    }
    
    // Mostrar loading
    document.getElementById('loading').classList.add('active');
    
    try {
        // IMPORTANTE: Verifique se este é o caminho CORRETO da sua API
        const response = await fetch('http://localhost/PROJETOS/PROJETO%201/api/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email: email,
                senha: senha,
                tipo: tipo
            })
        });
        
        const result = await response.json();
        console.log('Resposta da API:', result); // Para debug
        
        // Esconder loading
        document.getElementById('loading').classList.remove('active');
        
        if (result.success) {
            // Salvar usuário no localStorage
            localStorage.setItem('usuarioLogado', JSON.stringify(result.data));
            
            mostrarMensagem('sucesso', 'Login realizado! Redirecionando...', 'loginMensagem');
            
            // Redirecionar
            setTimeout(() => {
                window.location.href = result.data.redirect;
            }, 1000);
        } else {
            mostrarMensagem('erro', result.message, 'loginMensagem');
        }
    } catch (error) {
        console.error('Erro detalhado:', error);
        document.getElementById('loading').classList.remove('active');
        mostrarMensagem('erro', 'Erro de conexão: ' + error.message, 'loginMensagem');
    }
}

