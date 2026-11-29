<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$quadroId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$quadroId || !pode_acessar_quadro($quadroId)) {
    $_SESSION['erro'] = 'Quadro inválido ou sem permissão.';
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

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    if ($titulo === '') {
        $erro = 'Informe o título do quadro.';
    } else {
        $pdo->prepare("UPDATE quadros SET titulo = ? WHERE id = ?")->execute([$titulo, $quadroId]);
        $_SESSION['mensagem'] = 'Quadro atualizado!';
        header('Location: meus_quadros.php');
        exit;
    }
}

$pageTitle = 'Editar Quadro — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: var(--background);">
    <div class="card-soft p-4 p-md-5" style="max-width: 460px; width: 100%;">
        <h1 class="h3 fw-bold mb-4">Editar Quadro</h1>

        <?php if ($erro): ?>
            <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-4">
                <label class="form-label small fw-semibold">Título do Quadro</label>
                <input type="text" name="titulo" class="form-control rounded-3 py-2" value="<?= e($quadro['titulo']) ?>" required autofocus>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-accent">Salvar</button>
                <a href="meus_quadros.php" class="chip">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>