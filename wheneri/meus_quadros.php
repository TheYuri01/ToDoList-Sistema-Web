<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$usuarioId = (int)$_SESSION['usuario_id'];

$stmt = $pdo->prepare("
    SELECT q.*,
           (SELECT COUNT(*) FROM blocos b WHERE b.quadro_id = q.id) AS total_blocos
    FROM quadros q
    WHERE q.usuario_id = ?
    ORDER BY q.id DESC
");
$stmt->execute([$usuarioId]);
$quadros = $stmt->fetchAll();

$mensagem = $_SESSION['mensagem'] ?? '';
$erro = $_SESSION['erro'] ?? '';
unset($_SESSION['mensagem'], $_SESSION['erro']);

$pageTitle = 'Meus Quadros — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="min-vh-100 p-4 p-md-5" style="background: var(--background);">
    <div class="container" style="max-width: 1100px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1">Meus Quadros</h1>
                <p class="text-muted-foreground small mb-0">Gerencie seus quadros e organize seus blocos</p>
            </div>
            <div class="d-flex gap-2">
                <a href="quadro_novo.php" class="btn-accent">+ Novo Quadro</a>
            </div>
        </div>

        <?php if ($mensagem): ?>
            <div class="alert alert-success py-2 small"><?= e($mensagem) ?></div>
        <?php endif; ?>
        <?php if ($erro): ?>
            <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
        <?php endif; ?>

        <div class="row g-3">
            <?php foreach ($quadros as $q): ?>
                <div class="col-md-4">
                    <div class="card-soft p-4 h-100 d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <h5 class="fw-bold mb-0 text-truncate"><?= e($q['titulo']) ?></h5>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <a href="quadro_editar.php?id=<?= (int)$q['id'] ?>" class="btn btn-sm text-muted-foreground" title="Editar quadro">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="quadro_excluir.php" class="d-inline m-0" onsubmit="return confirm('Excluir este quadro e todos os blocos/tarefas dentro dele?')">
                                    <input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
                                    <button type="submit" class="btn btn-sm text-danger" title="Excluir quadro">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <p class="small text-muted-foreground mb-4">
                            <?= (int)$q['total_blocos'] ?> <?= (int)$q['total_blocos'] === 1 ? 'bloco' : 'blocos' ?>
                        </p>

                        <a href="quadro.php?id=<?= (int)$q['id'] ?>" class="btn-accent mt-auto w-100 text-center">
                            Abrir Quadro
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($quadros)): ?>
                <div class="col-12">
                    <div class="card-soft p-5 text-center text-muted-foreground">
                        Você ainda não tem quadros. Clique em <strong>+ Novo Quadro</strong> para começar.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>