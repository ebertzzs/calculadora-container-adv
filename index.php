<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Calculos - Transpoli</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Gerenciador de Calculos</h1>
        <p class="subtitle">Transpoli - Armazenagem & ADV</p>
    </header>

    <div class="toolbar">
        <div class="filtros">
            <button class="btn-filtro active" data-filtro="todos">Todos</button>
            <button class="btn-filtro" data-filtro="pendente">Pendentes</button>
            <button class="btn-filtro" data-filtro="concluido">Concluidos</button>
        </div>
        <button class="btn-add" id="btnAdicionar">+ Nova Tarefa</button>
    </div>

    <div id="listaTarefas" class="lista-tarefas">
        <p class="loading">Carregando...</p>
    </div>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <div class="modal-header">
            <h2 id="modalTitulo">Nova Tarefa</h2>
            <button class="btn-fechar" id="btnFechar">&times;</button>
        </div>
        <form id="formTarefa">
            <input type="hidden" id="tarefaId" name="id">

            <label for="descricao">Descricao *</label>
            <input type="text" id="descricao" name="descricao" placeholder="Ex: Container ABCD1234567" required>

            <div class="form-row">
                <div class="form-group">
                    <label for="data_entrada">Data de Entrada *</label>
                    <input type="date" id="data_entrada" name="data_entrada" required>
                </div>
                <div class="form-group">
                    <label for="data_saida">Data de Saida</label>
                    <input type="date" id="data_saida" name="data_saida">
                    <small>Deixe vazio para usar a data atual</small>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="pallets">Qtd. Pallets *</label>
                    <input type="number" id="pallets" name="pallets" min="1" value="1" required>
                </div>
                <div class="form-group">
                    <label for="valor_nf">Valor da NF (R$) *</label>
                    <input type="number" id="valor_nf" name="valor_nf" step="0.01" min="0" placeholder="0.00" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="valor_armazenagem_unitario">Valor Armazenagem (R$/dia)</label>
                    <input type="number" id="valor_armazenagem_unitario" name="valor_armazenagem_unitario" step="0.01" value="1.30">
                </div>
                <div class="form-group">
                    <label for="taxa_adv">Taxa ADV</label>
                    <input type="number" id="taxa_adv" name="taxa_adv" step="0.000001" value="0.001500">
                </div>
            </div>

            <button type="submit" class="btn-salvar" id="btnSalvar">Salvar</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const listaTarefas = document.getElementById('listaTarefas');
    const modalOverlay = document.getElementById('modalOverlay');
    const formTarefa = document.getElementById('formTarefa');
    const btnAdicionar = document.getElementById('btnAdicionar');
    const btnFechar = document.getElementById('btnFechar');
    const modalTitulo = document.getElementById('modalTitulo');
    let filtroAtual = 'todos';

    // Load tasks
    function carregarTarefas() {
        fetch('api.php?action=listar&filtro=' + filtroAtual)
            .then(r => r.json())
            .then(data => {
                if (!data.success) {
                    listaTarefas.innerHTML = '<p class="erro">Erro ao carregar tarefas.</p>';
                    return;
                }
                if (data.tarefas.length === 0) {
                    listaTarefas.innerHTML = '<p class="vazio">Nenhuma tarefa encontrada. Clique em "+ Nova Tarefa" para adicionar.</p>';
                    return;
                }
                listaTarefas.innerHTML = data.tarefas.map(t => renderTarefa(t)).join('');
            })
            .catch(() => {
                listaTarefas.innerHTML = '<p class="erro">Erro de conexao com o servidor.</p>';
            });
    }

    function renderTarefa(t) {
        const c = t.calculo;
        const statusClass = t.status === 'concluido' ? 'concluido' : 'pendente';
        const statusLabel = t.status === 'concluido' ? 'Concluido' : 'Pendente';
        const checkIcon = t.status === 'concluido' ? '&#10003;' : '';
        const dataSaida = t.data_saida ? t.data_saida : 'Hoje';

        return `
        <div class="tarefa-card ${statusClass}" data-id="${t.id}">
            <div class="tarefa-header">
                <div class="tarefa-left">
                    <button class="btn-check ${statusClass}" onclick="toggleStatus(${t.id})" title="Alternar status">
                        ${checkIcon}
                    </button>
                    <div>
                        <h3 class="tarefa-descricao">${escapeHtml(t.descricao)}</h3>
                        <span class="tarefa-datas">${formatDate(t.data_entrada)} &rarr; ${dataSaida === 'Hoje' ? 'Hoje' : formatDate(dataSaida)}</span>
                        <span class="badge-status ${statusClass}">${statusLabel}</span>
                    </div>
                </div>
                <div class="tarefa-actions">
                    <button class="btn-edit" onclick="editarTarefa(${t.id})" title="Editar">&#9998;</button>
                    <button class="btn-delete" onclick="excluirTarefa(${t.id})" title="Excluir">&#128465;</button>
                </div>
            </div>
            <div class="tarefa-detalhes">
                <div class="detalhe">
                    <span class="detalhe-label">Dias</span>
                    <span class="detalhe-valor">${c.diffDays}</span>
                </div>
                <div class="detalhe">
                    <span class="detalhe-label">Pallets</span>
                    <span class="detalhe-valor">${t.pallets}</span>
                </div>
                <div class="detalhe">
                    <span class="detalhe-label">Armazenagem</span>
                    <span class="detalhe-valor">R$ ${formatMoney(c.valorArmazenagem)}</span>
                </div>
                <div class="detalhe">
                    <span class="detalhe-label">ADV</span>
                    <span class="detalhe-valor">R$ ${formatMoney(c.ADV)}</span>
                </div>
                <div class="detalhe">
                    <span class="detalhe-label">ISS (5%)</span>
                    <span class="detalhe-valor">R$ ${formatMoney(c.iss)}</span>
                </div>
                <div class="detalhe destaque">
                    <span class="detalhe-label">Valor Final</span>
                    <span class="detalhe-valor">R$ ${formatMoney(c.valorFinal)}</span>
                </div>
            </div>
        </div>`;
    }

    // Filter buttons
    document.querySelectorAll('.btn-filtro').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelector('.btn-filtro.active').classList.remove('active');
            this.classList.add('active');
            filtroAtual = this.dataset.filtro;
            carregarTarefas();
        });
    });

    // Open modal
    btnAdicionar.addEventListener('click', function() {
        formTarefa.reset();
        document.getElementById('tarefaId').value = '';
        document.getElementById('valor_armazenagem_unitario').value = '1.30';
        document.getElementById('taxa_adv').value = '0.001500';
        document.getElementById('pallets').value = '1';
        modalTitulo.textContent = 'Nova Tarefa';
        document.getElementById('btnSalvar').textContent = 'Salvar';
        modalOverlay.classList.add('active');
    });

    // Close modal
    btnFechar.addEventListener('click', fecharModal);
    modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) fecharModal();
    });

    function fecharModal() {
        modalOverlay.classList.remove('active');
    }

    // Submit form
    formTarefa.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = document.getElementById('tarefaId').value;
        const action = id ? 'editar' : 'adicionar';
        formData.append('action', action);

        fetch('api.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    fecharModal();
                    carregarTarefas();
                } else {
                    alert(data.message || 'Erro ao salvar.');
                }
            })
            .catch(() => alert('Erro de conexao.'));
    });

    // Global functions
    window.toggleStatus = function(id) {
        const formData = new FormData();
        formData.append('action', 'toggle_status');
        formData.append('id', id);

        fetch('api.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.success) carregarTarefas();
            });
    };

    window.editarTarefa = function(id) {
        // Find task data from current list
        fetch('api.php?action=listar&filtro=todos')
            .then(r => r.json())
            .then(data => {
                const t = data.tarefas.find(t => t.id == id);
                if (!t) return;

                document.getElementById('tarefaId').value = t.id;
                document.getElementById('descricao').value = t.descricao;
                document.getElementById('data_entrada').value = t.data_entrada;
                document.getElementById('data_saida').value = t.data_saida || '';
                document.getElementById('pallets').value = t.pallets;
                document.getElementById('valor_nf').value = t.valor_nf;
                document.getElementById('valor_armazenagem_unitario').value = t.valor_armazenagem_unitario;
                document.getElementById('taxa_adv').value = t.taxa_adv;
                modalTitulo.textContent = 'Editar Tarefa';
                document.getElementById('btnSalvar').textContent = 'Atualizar';
                modalOverlay.classList.add('active');
            });
    };

    window.excluirTarefa = function(id) {
        if (!confirm('Tem certeza que deseja excluir esta tarefa?')) return;

        const formData = new FormData();
        formData.append('action', 'excluir');
        formData.append('id', id);

        fetch('api.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.success) carregarTarefas();
            });
    };

    // Helper functions
    function formatMoney(val) {
        return parseFloat(val).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function formatDate(dateStr) {
        if (!dateStr) return '';
        const parts = dateStr.split('-');
        return parts[2] + '/' + parts[1] + '/' + parts[0];
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // Initial load
    carregarTarefas();
});
</script>

</body>
</html>
