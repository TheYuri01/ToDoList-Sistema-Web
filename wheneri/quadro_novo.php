<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    if ($titulo === '') {
        $erro = 'Informe o título do quadro.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO quadros (titulo, usuario_id) VALUES (?, ?)");
        $stmt->execute([$titulo, (int)$_SESSION['usuario_id']]);
        $quadroId = (int)$pdo->lastInsertId();

        $_SESSION['mensagem'] = 'Quadro criado com sucesso!';
        header("Location: quadro.php?id=$quadroId");
        exit;
    }
}

$pageTitle = 'Novo Quadro — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: var(--background);">
    <div class="card-soft p-4 p-md-5" style="max-width: 460px; width: 100%;">
        <h1 class="h3 fw-bold mb-1">Novo Quadro</h1>
        <p class="text-muted-foreground small mb-4">Depois você poderá adicionar quantos blocos quiser.</p>

        <?php if ($erro): ?>
            <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-4">
                <label class="form-label small fw-semibold">Título do Quadro</label>
                <input type="text" name="titulo" class="form-control rounded-3 py-2" placeholder="Ex: Faculdade, Projeto Integrador..." required autofocus>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-accent">Criar Quadro</button>
                <a href="meus_quadros.php" class="chip">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>