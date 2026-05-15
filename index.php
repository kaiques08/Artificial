<?php
require_once 'config.php';
require_once 'src/Transaction.php';
require_once 'src/AiAdvisor.php';
require_once 'src/User.php';

$userModel = new User($pdo);
if (!$userModel->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$transactionModel = new Transaction($pdo);
$aiModel = new AiAdvisor();

$user_id = $_SESSION['user_id'];
$transactions = $transactionModel->getAll($user_id);
$balance = $transactionModel->getBalance($user_id);
$insights = $aiModel->generateInsights($balance, $transactions);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Financeiro AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background-color: #f0f2f5; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card-balance:hover { transform: translateY(-5px); }
        .ai-badge { background: linear-gradient(45deg, #6610f2, #d63384); color: white; }
        .btn-primary {
            background: #667eea;
            border: none;
        }
        .btn-primary:hover {
            background: #5a6fd1;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1"><i class="fas fa-robot me-2"></i>Finanças AI</span>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">Olá, <?php echo htmlspecialchars($_SESSION['user_nome'] ?? 'Usuário'); ?></span>
            <form action="auth_actions.php" method="POST" class="d-inline">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="btn btn-outline-light btn-sm"><i class="fas fa-sign-out-alt me-1"></i> Sair</button>
            </form>
        </div>
    </div>
</nav>

<div class="container">
    
    <!-- Cards de Resumo -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-balance text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Receitas</h5>
                    <h3 class="card-text">R$ <?php echo number_format($balance['receita'], 2, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-balance text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Despesas</h5>
                    <h3 class="card-text">R$ <?php echo number_format($balance['despesa'], 2, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-balance text-white <?php echo $balance['saldo'] >= 0 ? 'bg-primary' : 'bg-warning'; ?> mb-3">
                <div class="card-body">
                    <h5 class="card-title">Saldo Total</h5>
                    <h3 class="card-text">R$ <?php echo number_format($balance['saldo'], 2, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Seção de Insights da IA -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><span class="badge ai-badge me-2">AI Insights</span> Análise Inteligente</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($insights as $insight): ?>
                        <div class="alert alert-<?php echo $insight['tipo']; ?> d-flex align-items-center" role="alert">
                            <div><?php echo $insight['msg']; ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Formulário -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Nova Transação</h5>
                </div>
                <div class="card-body">
                    <form action="actions.php" method="POST">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="mb-3">
                            <label class="form-label">Descrição</label>
                            <input type="text" class="form-control" name="descricao" id="descricao" required placeholder="Ex: Uber para o trabalho">
                            <div class="form-text text-primary" id="ai-suggestion" style="display:none;">
                                <i class="fas fa-magic"></i> IA Sugere: <span id="sugestao-texto"></span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Valor (R$)</label>
                            <input type="number" step="0.01" class="form-control" name="valor" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" name="tipo">
                                <option value="despesa">Despesa</option>
                                <option value="receita">Receita</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Categoria</label>
                            <select class="form-select" name="categoria" id="categoria">
                                <option value="">Selecione ou deixe Automático</option>
                                <option value="Alimentação">Alimentação</option>
                                <option value="Transporte">Transporte</option>
                                <option value="Moradia">Moradia</option>
                                <option value="Lazer">Lazer</option>
                                <option value="Saúde">Saúde</option>
                                <option value="Educação">Educação</option>
                                <option value="Salário">Salário</option>
                                <option value="Outros">Outros</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Data</label>
                            <input type="date" class="form-control" name="data" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Adicionar</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Histórico Recente</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th>Valor</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $t): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($t['data_transacao'])); ?></td>
                                    <td><?php echo htmlspecialchars($t['descricao']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($t['categoria']); ?></span></td>
                                    <td class="<?php echo $t['tipo'] == 'receita' ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo $t['tipo'] == 'receita' ? '+' : '-'; ?> 
                                        R$ <?php echo number_format($t['valor'], 2, ',', '.'); ?>
                                    </td>
                                    <td>
                                        <a href="actions.php?action=delete&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tem certeza?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if(empty($transactions)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Nenhuma transação encontrada.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Script Simples de "IA" no Frontend
const descInput = document.getElementById('descricao');
const catSelect = document.getElementById('categoria');
const suggestionBox = document.getElementById('ai-suggestion');
const suggestionText = document.getElementById('sugestao-texto');

let timeout = null;

descInput.addEventListener('input', function() {
    clearTimeout(timeout);
    const text = this.value;
    
    if (text.length < 3) {
        suggestionBox.style.display = 'none';
        return;
    }

    timeout = setTimeout(() => {
        fetch('api_ai.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ descricao: text })
        })
        .then(response => response.json())
        .then(data => {
            if (data.categoria) {
                suggestionBox.style.display = 'block';
                suggestionText.textContent = data.categoria;
                // Auto-select if the user hasn't manually selected yet (optional, maybe intrusive)
                if (catSelect.value === "") {
                    catSelect.value = data.categoria;
                }
            }
        });
    }, 500); // Wait 500ms after typing stops
});
</script>

</body>
</html>