<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/lib/profile.php';

$modo = (($_GET['modo'] ?? $_POST['modo'] ?? 'login') === 'register') ? 'register' : 'login';
$erro = '';
$mensagem = $_SESSION['mensagem'] ?? '';
unset($_SESSION['mensagem']);

// Se for um simples acesso GET à tela de login, evita mostrar mensagens de outras páginas
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $mensagem === 'Tarefa criada com sucesso!') {
    $mensagem = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($modo === 'register') {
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

                    $stmt = $pdo->prepare(
                        "INSERT INTO usuarios (nome, email, senha, cor_avatar, adm) VALUES (?, ?, ?, ?, FALSE)"
                    );
                    $stmt->execute([$nome, $email, $hash, $corPadrao]);
                    $novoUserId = (int)$pdo->lastInsertId();

                    $pdo->prepare("INSERT INTO quadros (titulo, usuario_id) VALUES ('Geral', ?)")->execute([$novoUserId]);
                    $quadroId = (int)$pdo->lastInsertId();

                    $stmtBloco = $pdo->prepare("INSERT INTO blocos (titulo, quadro_id) VALUES (?, ?)");
                    foreach (['Iniciado', 'Fazendo', 'Concluído'] as $b) {
                        $stmtBloco->execute([$b, $quadroId]);
                    }

                    $pdo->commit();
                    $mensagem = 'Conta criada com sucesso! Agora faça login.';
                    $modo = 'login';
                } catch (Throwable $e) {
                    $pdo->rollBack();
                    $erro = 'Erro ao cadastrar conta.';
                }
            }
        }
    } else {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($email === '' || $senha === '') {
            $erro = 'Preencha e-mail e senha.';
        } else {
            $stmt = $pdo->prepare("SELECT id, nome, email, senha, cor_avatar, adm FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int)$usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_cor'] = $usuario['cor_avatar'] ?: ACCENTS[0]['v'];
                $_SESSION['accent_color'] = $_SESSION['usuario_cor'];
                $_SESSION['usuario_adm'] = (bool)$usuario['adm'];
                header('Location: meus_quadros.php');
                exit;
            }
            $erro = 'E-mail ou senha inválidos.';
        }
    }
}

$pageTitle = ($modo === 'register' ? 'Cadastrar' : 'Entrar') . ' — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: var(--background);">
    <div class="card-soft p-4 p-md-5" style="max-width: 440px; width: 100%;">
        <?php if ($modo === 'register'): ?>
            <h1 class="h2 fw-bold mb-1">Crie sua conta</h1>
            <p class="text-muted-foreground small mb-4">Comece a organizar suas tarefas hoje.</p>
        <?php else: ?>
            <h1 class="h2 fw-bold mb-1">Bem-vindo de volta</h1>
            <p class="text-muted-foreground small mb-4">Suas tarefas te esperam. Sem pressa.</p>
        <?php endif; ?>

        <!-- Seletor Entrar / Cadastrar igual ao protótipo -->
        <div class="d-flex rounded-pill p-1 mb-4" style="background: var(--secondary);">
            <button type="button" id="tabLogin" onclick="switchAuthMode('login')"
                class="flex-fill py-2 rounded-pill small border-0 <?= $modo === 'login' ? 'fw-semibold card-soft' : 'fw-medium bg-transparent text-muted-foreground' ?>">
                Entrar
            </button>
            <button type="button" id="tabRegister" onclick="switchAuthMode('register')"
                class="flex-fill py-2 rounded-pill small border-0 <?= $modo === 'register' ? 'fw-semibold card-soft' : 'fw-medium bg-transparent text-muted-foreground' ?>">
                Cadastrar
            </button>
        </div>

        <?php if ($mensagem): ?>
            <div class="alert alert-success py-2 small"><?= e($mensagem) ?></div>
        <?php endif; ?>
        <?php if ($erro): ?>
            <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post" id="authForm">
            <input type="hidden" name="modo" id="authModo" value="<?= e($modo) ?>">

            <div class="mb-3 <?= $modo === 'register' ? '' : 'd-none' ?>" id="campoNome">
                <label class="form-label small fw-semibold">Nome</label>
                <input type="text" name="nome" id="inputNome" class="form-control rounded-3 py-2"
                    placeholder="Seu nome" <?= $modo === 'register' ? 'required' : '' ?>>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">E-mail</label>
                <input type="email" name="email" class="form-control rounded-3 py-2"
                    style="border-color: var(--primary);" placeholder="voce@email.com" required>
            </div>

            <div class="mb-<?= $modo === 'register' ? '3' : '4' ?>" id="campoSenha">
                <label class="form-label small fw-semibold">Senha</label>
                <input type="password" name="senha" class="form-control rounded-3 py-2"
                    placeholder="••••••" required>
            </div>

            <div class="mb-4 <?= $modo === 'register' ? '' : 'd-none' ?>" id="campoConfirma">
                <label class="form-label small fw-semibold">Confirmar Senha</label>
                <input type="password" name="confirma" id="inputConfirma" class="form-control rounded-3 py-2"
                    placeholder="••••••" <?= $modo === 'register' ? 'required' : '' ?>>
            </div>

            <button type="submit" id="submitAuthBtn" class="btn-accent w-100 py-2">
                <?= $modo === 'register' ? 'Cadastrar conta' : 'Entrar' ?>
            </button>
        </form>
    </div>
</div>

<script>
function switchAuthMode(nextMode) {
    const isReg = nextMode === 'register';
    document.getElementById('authModo').value = nextMode;

    document.getElementById('campoNome').classList.toggle('d-none', !isReg);
    document.getElementById('campoConfirma').classList.toggle('d-none', !isReg);
    document.getElementById('inputNome').required = isReg;
    document.getElementById('inputConfirma').required = isReg;

    document.getElementById('submitAuthBtn').textContent = isReg ? 'Cadastrar conta' : 'Entrar';

    const tabLogin = document.getElementById('tabLogin');
    const tabRegister = document.getElementById('tabRegister');

    tabLogin.className = 'flex-fill py-2 rounded-pill small border-0 ' +
        (!isReg ? 'fw-semibold card-soft' : 'fw-medium bg-transparent text-muted-foreground');
    tabRegister.className = 'flex-fill py-2 rounded-pill small border-0 ' +
        (isReg ? 'fw-semibold card-soft' : 'fw-medium bg-transparent text-muted-foreground');
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>