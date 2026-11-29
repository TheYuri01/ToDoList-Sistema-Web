<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$quadroId = filter_input(INPUT_GET, 'quadro_id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'quadro_id', FILTER_VALIDATE_INT);

if (!$quadroId || !pode_acessar_quadro($quadroId)) {
    $_SESSION['erro'] = 'Quadro inválido ou sem permissão.';
    header('Location: meus_quadros.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    if ($titulo === '') {
        $erro = 'Informe o título do bloco.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO blocos (titulo, quadro_id) VALUES (?, ?)");
        $stmt->execute([$titulo, $quadroId]);
        $_SESSION['mensagem'] = 'Bloco criado com sucesso!';
        header("Location: quadro.php?id=$quadroId");
        exit;
    }
}

$pageTitle = 'Novo Bloco — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: var(--background);">
    <div class="card-soft p-4 p-md-5" style="max-width: 460px; width: 100%;">
        <h1 class="h3 fw-bold mb-1">Novo Bloco</h1>
        <p class="text-muted-foreground small mb-4">Crie um bloco para agrupar suas tarefas.</p>

        <?php if ($erro): ?>
            <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="quadro_id" value="<?= $quadroId ?>">
            <div class="mb-4">
                <label class="form-label small fw-semibold">Título do Bloco</label>
                <input type="text" name="titulo" class="form-control rounded-3 py-2" placeholder="Ex: Sprint 1, Back-end, Provas..." required autofocus>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-accent">Criar Bloco</button>
                <a href="quadro.php?id=<?= $quadroId ?>" class="chip">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>