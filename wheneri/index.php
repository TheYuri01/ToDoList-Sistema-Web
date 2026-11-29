<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$blocoId = filter_input(INPUT_GET, 'bloco_id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($blocoId) {
    header("Location: bloco.php?id=$blocoId");
    exit;
}

header('Location: meus_quadros.php');
exit;

$usuarioId = (int)$_SESSION['usuario_id'];
$padrao = ensure_default_board($pdo, $usuarioId);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao_cor'])) {
    $corEscolhida = $_POST['cor'] ?? ACCENTS[0]['v'];
    $coresValidas = array_column(ACCENTS, 'v');
    if (in_array($corEscolhida, $coresValidas, true)) {
        $_SESSION['accent_color'] = $corEscolhida;
        $_SESSION['usuario_cor'] = $corEscolhida;
        $pdo->prepare("UPDATE usuarios SET cor_avatar = ? WHERE id = ?")->execute([$corEscolhida, $usuarioId]);
    }
    header('Location: index.php');
    exit;
}

$busca = trim($_GET['busca'] ?? '');
$filtro = trim($_GET['filtro'] ?? 'Todas');
$view = ($_GET['view'] ?? 'list') === 'board' ? 'board' : 'list';

$stmtTags = $pdo->prepare("
    SELECT DISTINCT t.tag
    FROM tarefas t
    JOIN blocos b ON b.id = t.bloco_id
    JOIN quadros q ON q.id = b.quadro_id
    WHERE q.usuario_id = ?
    ORDER BY t.tag ASC
");
$stmtTags->execute([$usuarioId]);
$userTags = array_column($stmtTags->fetchAll(), 'tag');
$chips = array_values(array_unique(array_merge(['Todas', 'Hoje'], $userTags ?: ['Estudos', 'Faculdade', 'Saúde', 'Pessoal'])));

$sql = "
    SELECT t.*, q.titulo AS quadro_titulo
    FROM tarefas t
    JOIN blocos b ON b.id = t.bloco_id
    JOIN quadros q ON q.id = b.quadro_id
    WHERE q.usuario_id = ?
";
$params = [$usuarioId];

if ($busca !== '') {
    $sql .= " AND (t.titulo LIKE ? OR t.tag LIKE ?)";
    $params[] = "%$busca%";
    $params[] = "%$busca%";
}

if ($filtro === 'Hoje') {
    $sql .= " AND t.prazo = 'Hoje'";
} elseif ($filtro !== '' && $filtro !== 'Todas') {
    $sql .= " AND t.tag = ?";
    $params[] = $filtro;
}

$sql .= " ORDER BY t.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tarefas = $stmt->fetchAll();

$feedbackAi = $_SESSION['feedback_ai'] ?? '';
$erroMsg = $_SESSION['erro'] ?? '';
$okMsg = $_SESSION['mensagem'] ?? '';
unset($_SESSION['feedback_ai'], $_SESSION['erro'], $_SESSION['mensagem']);

$avatarCor = $_SESSION['usuario_cor'] ?? ACCENTS[0]['v'];
$accentAtual = $_SESSION['accent_color'] ?? ACCENTS[0]['v'];

$pageTitle = 'Wheneri — Suas tarefas organizadas com IA';
require __DIR__ . '/includes/header.php';
?>
<div class="wheneri-layout">
    <!-- Sidebar Assistente IA -->
    <aside class="wheneri-sidebar">
        <div class="d-flex align-items-center justify-content-between px-4 pt-4 pb-3">
            <span class="fw-bold fs-5">Assistente IA</span>
            <a href="meus_quadros.php" class="chip py-1 px-3 small" title="Meus Quadros">
                <i class="bi bi-kanban"></i> Quadros
            </a>
        </div>

        <div class="px-3 d-flex flex-column gap-3" style="flex: 1 1 auto; overflow-y: auto;">
            <div class="chat-bubble-ai">
                Oi! Me conte sua rotina ou demandas e eu organizo suas tarefas por prioridade.
            </div>
            <?php if ($feedbackAi !== ''): ?>
                <div class="chat-bubble-ai" style="white-space: pre-line;">
                    <?= e($feedbackAi) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="p-3">
            <form method="post" action="tarefa_salvar.php" class="chat-input-box" onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();this.submit();}">
                <input type="hidden" name="acao_ia" value="1">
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

    <!-- Área Principal -->
    <main class="wheneri-main px-4 py-4 px-md-5 pt-md-5">
        <?php if ($erroMsg): ?>
            <div class="alert alert-danger py-2 small"><?= e($erroMsg) ?></div>
        <?php endif; ?>
        <?php if ($okMsg): ?>
            <div class="alert alert-success py-2 small"><?= e($okMsg) ?></div>
        <?php endif; ?>

        <header class="d-flex flex-wrap align-items-start justify-content-between gap-4">
            <div>
                <h1 class="hero-title">Suas tarefas,<br>uma lista simples</h1>
                <p class="mt-3 mb-0 fw-semibold text-accent">Organização e Produtividade com IA</p>
            </div>

            <div class="d-flex align-items-center gap-2 position-relative">
                <button type="button" class="avatar-btn" style="background: <?= e($avatarCor) ?>;" data-bs-toggle="dropdown" aria-expanded="false" title="<?= e($_SESSION['usuario_nome']) ?> — conectado">
                    <?= e(initial_of($_SESSION['usuario_nome'])) ?>
                </button>
                <div class="dropdown-menu dropdown-menu-end card-soft border-0 p-3 mt-2" style="min-width: 14rem;">
                    <p class="mb-0 small fw-bold"><?= e($_SESSION['usuario_nome']) ?></p>
                    <p class="mb-2 small text-muted-foreground"><?= e($_SESSION['usuario_email'] ?? '') ?></p>
                    <hr class="my-2">
                    <a href="meus_quadros.php" class="d-flex align-items-center gap-2 py-1 text-decoration-none text-reset small">
                        <i class="bi bi-kanban"></i> Meus Quadros
                    </a>
                    <a href="logout.php" class="d-flex align-items-center gap-2 py-1 text-decoration-none text-reset small mt-1">
                        <i class="bi bi-box-arrow-right"></i> Sair
                    </a>
                </div>
            </div>
        </header>

        <!-- Barra de busca e ações -->
        <div class="d-flex align-items-center gap-3 mt-5">
            <form method="get" class="flex-fill d-flex align-items-center gap-3 surface rounded-pill px-4 py-3 mb-0">
                <input type="hidden" name="filtro" value="<?= e($filtro) ?>">
                <input type="hidden" name="view" value="<?= e($view) ?>">
                <i class="bi bi-search fs-5 text-muted-foreground"></i>
                <input type="text" name="busca" value="<?= e($busca) ?>" class="border-0 bg-transparent w-100" style="outline: none; color: inherit;" placeholder="Buscar">
            </form>

            <a href="index.php?<?= http_build_query(['busca' => $busca, 'filtro' => $filtro, 'view' => $view === 'list' ? 'board' : 'list']) ?>"
               class="round-btn surface" title="Alternar Lista / Quadro">
                <i class="bi <?= $view === 'list' ? 'bi-layout-three-columns' : 'bi-list-ul' ?>"></i>
            </a>

            <!-- Paleta de Cores -->
            <div class="position-relative">
                <button type="button" class="round-btn surface" onclick="document.getElementById('paletaBox').classList.toggle('d-none')" title="Cor de destaque">
                    <i class="bi bi-palette"></i>
                </button>
                <div id="paletaBox" class="popover-card card-soft p-3 d-none">
                    <p class="small fw-semibold mb-2">Cor de destaque</p>
                    <form method="post" class="d-flex gap-2">
                        <input type="hidden" name="acao_cor" value="1">
                        <?php foreach (ACCENTS as $a): ?>
                            <button type="submit" name="cor" value="<?= e($a['v']) ?>"
                                    class="swatch <?= $accentAtual === $a['v'] ? 'is-selected' : '' ?>"
                                    style="background: <?= e($a['v']) ?>;" title="<?= e($a['name']) ?>"></button>
                        <?php endforeach; ?>
                    </form>
                </div>
            </div>

            <!-- Configurações de Tema -->
            <div class="position-relative">
                <button type="button" class="round-btn surface" onclick="document.getElementById('temaBox').classList.toggle('d-none')" title="Configurações">
                    <i class="bi bi-gear"></i>
                </button>
                <div id="temaBox" class="popover-card card-soft p-2 d-none">
                    <p class="px-2 pt-1 mb-1 small fw-semibold">Configurações</p>
                    <p class="px-2 mb-1 text-muted-foreground" style="font-size: 0.7rem; text-transform: uppercase;">Tema</p>
                    <button type="button" onclick="setWheneriTheme('light')" class="btn btn-sm w-100 text-start d-flex align-items-center gap-2">
                        <i class="bi bi-sun text-accent"></i> Tema claro
                    </button>
                    <button type="button" onclick="setWheneriTheme('dark')" class="btn btn-sm w-100 text-start d-flex align-items-center gap-2">
                        <i class="bi bi-moon text-accent"></i> Tema escuro
                    </button>
                </div>
            </div>
        </div>

        <!-- Chips de Filtro -->
        <div class="d-flex flex-wrap gap-2 mt-4">
            <?php foreach ($chips as $chip): ?>
                <a href="index.php?<?= http_build_query(['busca' => $busca, 'filtro' => $chip, 'view' => $view]) ?>"
                   class="chip <?= $filtro === $chip ? 'chip-active' : '' ?>">
                    <?= e($chip) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Nova Tarefa Rápida -->
        <form method="post" action="tarefa_salvar.php" class="card-soft d-flex flex-wrap align-items-center gap-3 px-4 py-3 mt-4">
            <input type="hidden" name="quadro_id" value="<?= $padrao['quadro_id'] ?>">
            <input type="hidden" name="bloco_id" value="<?= $padrao['bloco_id'] ?>">
            <input type="hidden" name="tag" value="<?= in_array($filtro, ['Todas', 'Hoje'], true) ? 'Pessoal' : e($filtro) ?>">
            <i class="bi bi-plus fs-4 text-muted-foreground"></i>
            <input type="text" name="titulo" class="border-0 bg-transparent flex-fill" style="outline:none; color:inherit; min-width:180px;" placeholder="Nova tarefa..." required>
            <select name="prioridade" class="form-select form-select-sm rounded-pill w-auto">
                <option value="5">Prioridade Alta</option>
                <option value="3" selected>Prioridade Média</option>
                <option value="1">Prioridade Baixa</option>
            </select>
            <button type="submit" class="add-btn">Adicionar</button>
        </form>

        <?php if ($view === 'list'): ?>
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
                                <span>•</span>
                                <span><?= e($t['tag'] ?: 'Pessoal') ?></span>
                            </div>
                        </div>

                        <div class="row-actions d-flex gap-1">
                            <a href="tarefa_editar.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm text-muted-foreground" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="tarefa_excluir.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm text-danger" onclick="return confirm('Excluir tarefa?')" title="Excluir">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>

                        <p class="when"><?= e($t['prazo'] ?: 'Hoje') ?></p>

                        <a href="tarefa_status.php?id=<?= (int)$t['id'] ?>&status=<?= $nextStatus ?>"
                           class="check-btn <?= $done ? 'is-checked' : '' ?>" title="Alternar conclusão">
                            <i class="bi bi-check-lg"></i>
                        </a>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($tarefas)): ?>
                    <li class="text-center py-5 text-muted-foreground">Nada por aqui. Aproveite o descanso 🐦</li>
                <?php endif; ?>
            </ul>
        <?php else: ?>
            <?php
            $cols = ['todo' => 'Iniciado', 'doing' => 'Fazendo', 'done' => 'Concluído'];
            ?>
            <div class="row row-cols-1 row-cols-md-3 g-3 mt-4">
                <?php foreach ($cols as $colKey => $colLabel):
                    $colTasks = array_filter($tarefas, fn($t) => normalize_status((string)$t['status']) === $colKey);
                ?>
                    <div class="col">
                        <div class="board-col">
                            <p class="px-2 pb-2 mb-2 small fw-semibold">
                                <?= e($colLabel) ?> <span class="text-muted-foreground"><?= count($colTasks) ?></span>
                            </p>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($colTasks as $t):
                                    $lvl = priority_level_of((int)$t['prioridade']);
                                ?>
                                    <div class="card-soft p-3">
                                        <p class="fw-medium mb-2"><?= e($t['titulo']) ?> <?= e($t['emoji'] ?: '✨') ?></p>
                                        <div class="d-flex align-items-center justify-content-between small text-muted-foreground">
                                            <span>Prioridade <?= e($lvl['label']) ?></span>
                                            <span><?= e($t['tag'] ?: 'Pessoal') ?> · <?= e($t['prazo'] ?: 'Hoje') ?></span>
                                        </div>
                                        <div class="d-flex gap-2 mt-2 pt-2 border-top small">
                                            <a href="tarefa_status.php?id=<?= (int)$t['id'] ?>&status=todo" class="text-decoration-none">Iniciado</a>
                                            <a href="tarefa_status.php?id=<?= (int)$t['id'] ?>&status=doing" class="text-decoration-none">Fazendo</a>
                                            <a href="tarefa_status.php?id=<?= (int)$t['id'] ?>&status=done" class="text-decoration-none">Concluído</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</div>
<script>
function setWheneriTheme(mode) {
    document.documentElement.classList.toggle("dark", mode === "dark");
    try { localStorage.setItem("wheneri-theme", mode); } catch (e) {}
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>