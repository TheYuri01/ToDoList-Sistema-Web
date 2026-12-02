<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$quadroId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$quadroId || !pode_acessar_quadro($quadroId)) {
    $_SESSION['erro'] = 'Quadro não encontrado ou sem permissão.';
    header('Location: meus_quadros.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM quadros WHERE id = ?");
$stmt->execute([$quadroId]);
$quadro = $stmt->fetch();

if (!$quadro) {
    header('Location: meus_quadros.php');
    exit;
}

$stmtBlocos = $pdo->prepare("
    SELECT b.*,
           (SELECT COUNT(*) FROM tarefas t WHERE t.bloco_id = b.id) AS total_tarefas
    FROM blocos b
    WHERE b.quadro_id = ?
    ORDER BY b.id ASC
");
$stmtBlocos->execute([$quadroId]);
$blocos = $stmtBlocos->fetchAll();

$mensagem = $_SESSION['mensagem'] ?? '';
$erro = $_SESSION['erro'] ?? '';
unset($_SESSION['mensagem'], $_SESSION['erro']);

$pageTitle = e($quadro['titulo']) . ' — Blocos — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="min-vh-100 p-4 p-md-5" style="background: var(--background);">
    <div class="container" style="max-width: 1100px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1"><?= e($quadro['titulo']) ?></h1>
                <p class="text-muted-foreground small mb-0">Blocos deste quadro</p>
            </div>
            <div class="d-flex gap-2">
                <a href="meus_quadros.php" class="chip">← Voltar</a>
                <a href="bloco_novo.php?quadro_id=<?= $quadroId ?>" class="btn-accent">+ Novo Bloco</a>
            </div>
        </div>

        <?php if ($mensagem): ?>
            <div class="alert alert-success py-2 small"><?= e($mensagem) ?></div>
        <?php endif; ?>
        <?php if ($erro): ?>
            <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
        <?php endif; ?>

        <div class="row g-3">
            <?php foreach ($blocos as $b): ?>
                <div class="col-md-4">
                    <div class="card-soft p-4 h-100 d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <h5 class="fw-bold mb-0 text-truncate"><?= e($b['titulo']) ?></h5>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <a href="bloco_editar.php?id=<?= (int)$b['id'] ?>" class="btn btn-sm text-muted-foreground" title="Editar bloco">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="bloco_excluir.php" class="d-inline m-0" onsubmit="return confirm('Excluir este bloco e todas as tarefas dentro dele?')">
                                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                                    <button type="submit" class="btn btn-sm text-danger" title="Excluir bloco">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <p class="small text-muted-foreground mb-4">
                            <?= (int)$b['total_tarefas'] ?> <?= (int)$b['total_tarefas'] === 1 ? 'tarefa' : 'tarefas' ?>
                        </p>

                        <a href="bloco.php?id=<?= (int)$b['id'] ?>" class="btn-accent mt-auto w-100 text-center">
                            Abrir Bloco
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($blocos)): ?>
                <div class="col-12">
                    <div class="card-soft p-5 text-center text-muted-foreground">
                        Nenhum bloco criado neste quadro ainda. Clique em <strong>+ Novo Bloco</strong> para adicionar.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>