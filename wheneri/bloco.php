<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/lib/profile.php';
require_login();

$usuarioId = (int)$_SESSION['usuario_id'];

// Atualiza cor de destaque na sessão e no usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao_cor'])) {
    $corEscolhida = $_POST['cor'] ?? ACCENTS[0]['v'];
    $blocoRedirect = filter_input(INPUT_POST, 'bloco_id', FILTER_VALIDATE_INT);
    $coresValidas = array_column(ACCENTS, 'v');
    if (in_array($corEscolhida, $coresValidas, true)) {
        $_SESSION['accent_color'] = $corEscolhida;
        $_SESSION['usuario_cor'] = $corEscolhida;
        $pdo->prepare("UPDATE usuarios SET cor_avatar = ? WHERE id = ?")->execute([$corEscolhida, $usuarioId]);
    }
    header($blocoRedirect ? "Location: bloco.php?id=$blocoRedirect" : 'Location: meus_quadros.php');
    exit;
}

$blocoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$blocoId) {
    header('Location: meus_quadros.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT b.*, q.id AS quadro_id, q.titulo AS quadro_titulo
    FROM blocos b
    JOIN quadros q ON q.id = b.quadro_id
    WHERE b.id = ?
");
$stmt->execute([$blocoId]);
$bloco = $stmt->fetch();

if (!$bloco || !pode_acessar_quadro((int)$bloco['quadro_id'])) {
    $_SESSION['erro'] = 'Bloco não encontrado ou sem permissão.';
    header('Location: meus_quadros.php');
    exit;
}

$quadroId = (int)$bloco['quadro_id'];
$busca = trim($_GET['busca'] ?? '');
$filtroPrioridade = trim($_GET['prioridade'] ?? 'todas');
if (!in_array($filtroPrioridade, ['todas', 'alta', 'media', 'baixa'], true)) {
    $filtroPrioridade = 'todas';
}

// Paginação
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$limite = 10;
$offset = ($pagina - 1) * $limite;

// Monta o WHERE uma única vez
$sqlWhere = " WHERE bloco_id = ?";
$params = [$blocoId];

if ($busca !== '') {
    $sqlWhere .= " AND (titulo LIKE ? OR descricao LIKE ?)";
    $params[] = "%$busca%";
    $params[] = "%$busca%";
}

if ($filtroPrioridade === 'alta') {
    $sqlWhere .= " AND prioridade >= 4";
} elseif ($filtroPrioridade === 'media') {
    $sqlWhere .= " AND prioridade = 3";
} elseif ($filtroPrioridade === 'baixa') {
    $sqlWhere .= " AND prioridade <= 2";
}

// Conta total
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM tarefas " . $sqlWhere);
$stmtCount->execute($params);
$totalTarefas = (int)$stmtCount->fetchColumn();
$totalPaginas = (int)ceil($totalTarefas / $limite);

// Busca paginada
$sql = "SELECT * FROM tarefas " . $sqlWhere . " ORDER BY id DESC LIMIT $limite OFFSET $offset";
$stmtTarefas = $pdo->prepare($sql);
$stmtTarefas->execute($params);
$tarefas = $stmtTarefas->fetchAll();

$feedbackAi = $_SESSION['feedback_ai'] ?? '';
$erroMsg = $_SESSION['erro'] ?? '';
$okMsg = $_SESSION['mensagem'] ?? '';
unset($_SESSION['feedback_ai'], $_SESSION['erro'], $_SESSION['mensagem']);

$avatarCor = $_SESSION['usuario_cor'] ?? ACCENTS[0]['v'];
$accentAtual = $_SESSION['accent_color'] ?? ACCENTS[0]['v'];

$pageTitle = e($bloco['titulo']) . ' — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="wheneri-layout">
    <aside class="wheneri-sidebar">
        <div class="px-4 pt-4 pb-3">
            <span class="fw-bold fs-5">Assistente IA</span>
        </div>
        <div class="px-3 d-flex flex-column gap-3" style="flex: 1 1 auto; overflow-y: auto;">
            <div class="chat-bubble-ai">
                Oi! Me conte sua rotina ou demandas e eu organizo suas tarefas neste bloco por prioridade.
            </div>
            <?php if ($feedbackAi !== ''): ?>
                <div class="chat-bubble-ai" style="white-space: pre-line;"><?= e($feedbackAi) ?></div>
            <?php endif; ?>
        </div>
        <div class="p-3">
            <form method="post" action="tarefa_salvar.php" class="chat-input-box" onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();this.submit();}">
                <input type="hidden" name="acao_ia" value="1">
                <input type="hidden" name="quadro_id" value="<?= $quadroId ?>">
                <input type="hidden" name="bloco_id" value="<?= $blocoId ?>">
                <textarea name="titulo" rows="3" class="form-control border-0 bg-transparent p-0 shadow-none mb-2" style="resize:none; color: inherit;" placeholder="Ex: amanhã tenho prova de cálculo, preciso entregar o projeto, beber água e ir à academia" required></textarea>
                <div class="d-flex align-items-center justify-content-between">
                    <span class="text-muted-foreground small"><i class="bi bi-sparkles"></i> Organizar</span>
                    <button type="submit" class="btn btn-primary-accent rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" aria-label="Enviar">
                        <i class="bi bi-send"></i>
                    </button>
                </div>
            </form>
        </div>
    </aside>

    <main class="wheneri-main px-4 py-4 px-md-5 pt-md-5">
        <?php if ($erroMsg): ?><div class="alert alert-danger py-2 small"><?= e($erroMsg) ?></div><?php endif; ?>
        <?php if ($okMsg): ?><div class="alert alert-success py-2 small"><?= e($okMsg) ?></div><?php endif; ?>

        <header class="d-flex flex-wrap align-items-start justify-content-between gap-4">
            <div>
                <p class="small text-muted-foreground mb-1"><?= e($bloco['quadro_titulo']) ?></p>
                <h1 class="hero-title"><?= e($bloco['titulo']) ?></h1>
                <p class="mt-3 mb-0 fw-semibold text-accent">Organização e Produtividade com IA</p>
            </div>
            <div class="d-flex align-items-center gap-2 position-relative">
                <a href="quadro.php?id=<?= $quadroId ?>" class="chip">← Voltar para Blocos</a>
                <button type="button" class="avatar-btn" style="background: <?= e($avatarCor) ?>;" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= e(initial_of($_SESSION['usuario_nome'])) ?>
                </button>
                <div class="dropdown-menu dropdown-menu-end card-soft border-0 p-3 mt-2" style="min-width: 14rem;">
                    <p class="mb-0 small fw-bold"><?= e($_SESSION['usuario_nome']) ?></p>
                    <p class="mb-2 small text-muted-foreground"><?= e($_SESSION['usuario_email'] ?? '') ?></p>
                    <hr class="my-2">
                    <a href="meus_quadros.php" class="d-flex align-items-center gap-2 py-1 text-decoration-none text-reset small"><i class="bi bi-kanban"></i> Meus Quadros</a>
                    <a href="logout.php" class="d-flex align-items-center gap-2 py-1 text-decoration-none text-reset small mt-1"><i class="bi bi-box-arrow-right"></i> Sair</a>
                </div>
            </div>
        </header>

        <div class="d-flex align-items-center gap-3 mt-5">
            <form method="get" action="bloco.php" class="flex-fill d-flex align-items-center gap-3 surface rounded-pill px-4 py-3 mb-0">
                <input type="hidden" name="id" value="<?= $blocoId ?>">
                <input type="hidden" name="prioridade" value="<?= e($filtroPrioridade) ?>">
                <i class="bi bi-search fs-5 text-muted-foreground"></i>
                <input type="text" name="busca" value="<?= e($busca) ?>" class="border-0 bg-transparent w-100" style="outline: none; color: inherit;" placeholder="Buscar tarefa neste bloco...">
                <?php if ($busca !== ''): ?>
                    <a href="bloco.php?<?= http_build_query(['id' => $blocoId, 'prioridade' => $filtroPrioridade]) ?>" class="text-muted-foreground small"><i class="bi bi-x-lg"></i></a>
                <?php endif; ?>
            </form>
            <div class="position-relative">
                <button type="button" class="round-btn surface" onclick="document.getElementById('paletaBox').classList.toggle('d-none')" title="Cor de destaque"><i class="bi bi-palette"></i></button>
                <div id="paletaBox" class="popover-card card-soft p-3 d-none">
                    <p class="small fw-semibold mb-2">Cor de destaque</p>
                    <form method="post" class="d-flex gap-2">
                        <input type="hidden" name="acao_cor" value="1">
                        <input type="hidden" name="bloco_id" value="<?= $blocoId ?>">
                        <?php foreach (ACCENTS as $a): ?>
                            <button type="submit" name="cor" value="<?= e($a['v']) ?>" class="swatch <?= $accentAtual === $a['v'] ? 'is-selected' : '' ?>" style="background: <?= e($a['v']) ?>;" title="<?= e($a['name']) ?>"></button>
                        <?php endforeach; ?>
                    </form>
                </div>
            </div>
            <div class="position-relative">
                <button type="button" class="round-btn surface" onclick="document.getElementById('temaBox').classList.toggle('d-none')" title="Configurações"><i class="bi bi-gear"></i></button>
                <div id="temaBox" class="popover-card card-soft p-2 d-none">
                    <p class="px-2 pt-1 mb-1 small fw-semibold">Configurações</p>
                    <p class="px-2 mb-1 text-muted-foreground" style="font-size: 0.7rem; text-transform: uppercase;">Tema</p>
                    <button type="button" onclick="setWheneriTheme('light')" class="btn btn-sm w-100 text-start d-flex align-items-center gap-2"><i class="bi bi-sun text-accent"></i> Tema claro</button>
                    <button type="button" onclick="setWheneriTheme('dark')" class="btn btn-sm w-100 text-start d-flex align-items-center gap-2"><i class="bi bi-moon text-accent"></i> Tema escuro</button>
                </div>
            </div>
        </div>

        <?php
        $filtrosPrio = ['todas' => 'Todas', 'alta' => 'Prioridade Alta', 'media' => 'Prioridade Média', 'baixa' => 'Prioridade Baixa'];
        ?>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <?php foreach ($filtrosPrio as $chave => $rotulo): ?>
                <a href="bloco.php?<?= http_build_query(['id' => $blocoId, 'busca' => $busca, 'prioridade' => $chave]) ?>" class="chip <?= $filtroPrioridade === $chave ? 'chip-active' : '' ?>">
                    <?= e($rotulo) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="post" action="tarefa_salvar.php" class="card-soft d-flex flex-wrap align-items-center gap-3 px-4 py-3 mt-4">
            <input type="hidden" name="quadro_id" value="<?= $quadroId ?>">
            <input type="hidden" name="bloco_id" value="<?= $blocoId ?>">
            <input type="hidden" name="origem" value="bloco">
            <i class="bi bi-plus fs-4 text-muted-foreground"></i>
            <input type="text" name="titulo" class="border-0 bg-transparent flex-fill" style="outline:none; color:inherit; min-width:180px;" placeholder="Nova tarefa neste bloco..." required>
            <select name="prioridade" class="form-select form-select-sm rounded-pill w-auto">
                <option value="5">Prioridade Alta</option>
                <option value="3" selected>Prioridade Média</option>
                <option value="1">Prioridade Baixa</option>
            </select>
            <button type="submit" class="add-btn">Adicionar</button>
        </form>

        <ul class="list-unstyled d-flex flex-column gap-3 mt-4 mb-0">
            <?php foreach ($tarefas as $t):
                $st = normalize_status((string)$t['status']);
                $done = $st === 'done';
                $lvl = priority_level_of((int)$t['prioridade']);
                $nextStatus = $done ? 'todo' : 'done';
            ?>
                <li class="task-row card-soft">
                    <div class="flex-fill" style="min-width: 0;">
                        <p class="task-title text-truncate <?= $done ? 'is-done' : '' ?>">
                            <?= e($t['titulo']) ?> <?= e($t['emoji'] ?: '✨') ?>
                        </p>
                        <div class="d-flex align-items-center gap-2 mt-1 small text-muted-foreground">
                            <span>Prioridade <?= e($lvl['label']) ?></span>
                        </div>
                    </div>

                    <div class="row-actions d-flex gap-1 align-items-center">
                        <!-- Botão de Anexo (opcional, se você já tem) -->
                        <a href="tarefa_editar.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm text-muted-foreground" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <!-- Exclusão via POST -->
                        <form method="post" action="tarefa_excluir.php" class="d-inline m-0" onsubmit="return confirm('Excluir tarefa?')">
                            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                            <button type="submit" class="btn btn-sm text-danger" title="Excluir">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>

                    <p class="when"><?= e($t['prazo'] ?: 'Hoje') ?></p>

                    <a href="tarefa_status.php?id=<?= (int)$t['id'] ?>&status=<?= $nextStatus ?>&voltar=bloco&bloco_id=<?= $blocoId ?>" class="check-btn <?= $done ? 'is-checked' : '' ?>" title="Alternar conclusão">
                        <i class="bi bi-check-lg"></i>
                    </a>
                </li>
            <?php endforeach; ?>

            <?php if (empty($tarefas)): ?>
                <li class="card-soft p-5 text-center text-muted-foreground">Nenhuma tarefa encontrada neste bloco.</li>
            <?php endif; ?>
        </ul>

        <!-- Paginação do Bloco -->
        <?php if ($totalPaginas > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                        <li class="page-item <?= $i === $pagina ? 'active' : '' ?>">
                            <a class="page-link" href="bloco.php?<?= http_build_query([
                                                                        'id' => $blocoId,
                                                                        'busca' => $busca,
                                                                        'prioridade' => $filtroPrioridade,
                                                                        'pagina' => $i
                                                                    ]) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </main>
</div>
<script>
    function setWheneriTheme(mode) {
        document.documentElement.classList.toggle("dark", mode === "dark");
        try {
            localStorage.setItem("wheneri-theme", mode);
        } catch (e) {}
    }
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>