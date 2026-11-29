<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/lib/profile.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma'] ?? '';

    if ($nome === '' || $email === '' || $senha === '') {
        $erro = 'Preencha todos os campos.';
    } elseif (!is_valid_email($email)) {
        $erro = 'E-mail inválido ou domínio não permitido.';
    } elseif (!is_valid_password($senha)) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirma) {
        $erro = 'As senhas não coincidem.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erro = 'E-mail já cadastrado.';
        } else {
            $pdo->beginTransaction();
            try {
                $hash = password_hash($senha, PASSWORD_DEFAULT);
                $corPadrao = ACCENTS[0]['v'];
                $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, cor_avatar, adm) VALUES (?, ?, ?, ?, FALSE)");
                $stmt->execute([$nome, $email, $hash, $corPadrao]);
                $novoUserId = (int)$pdo->lastInsertId();

                $pdo->prepare("INSERT INTO quadros (titulo, usuario_id) VALUES ('Geral', ?)")->execute([$novoUserId]);
                $quadroId = (int)$pdo->lastInsertId();

                $stmtBloco = $pdo->prepare("INSERT INTO blocos (titulo, quadro_id) VALUES (?, ?)");
                foreach (['Iniciado', 'Fazendo', 'Concluído'] as $b) {
                    $stmtBloco->execute([$b, $quadroId]);
                }

                $pdo->commit();
                $_SESSION['mensagem'] = 'Cadastro realizado! Faça login.';
                header('Location: login.php');
                exit;
            } catch (Throwable $e) {
                $pdo->rollBack();
                $erro = 'Erro ao criar conta.';
            }
        }
    }
}

$pageTitle = 'Cadastrar — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: var(--background);">
    <div class="card-soft p-4 p-md-5" style="max-width: 440px; width: 100%;">
        <h1 class="h2 fw-bold mb-1">Crie sua conta</h1>
        <p class="text-muted-foreground small mb-4">Organize sua rotina sem complicação.</p>

        <div class="d-flex rounded-pill p-1 mb-4" style="background: var(--secondary);">
            <a href="login.php" class="flex-fill text-center py-2 rounded-pill small fw-medium text-decoration-none text-muted-foreground">Entrar</a>
            <a href="register.php" class="flex-fill text-center py-2 rounded-pill small fw-semibold text-decoration-none card-soft">Cadastrar</a>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Nome</label>
                <input type="text" name="nome" class="form-control rounded-3 py-2" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">E-mail</label>
                <input type="email" name="email" class="form-control rounded-3 py-2" placeholder="voce@email.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Senha</label>
                <input type="password" name="senha" class="form-control rounded-3 py-2" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Confirmar Senha</label>
                <input type="password" name="confirma" class="form-control rounded-3 py-2" required>
            </div>
            <button type="submit" class="btn-accent w-100 py-2">Cadastrar</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>