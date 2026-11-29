<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$tarefaId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$tarefaId) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT t.*, b.quadro_id
    FROM tarefas t
    JOIN blocos b ON b.id = t.bloco_id
    WHERE t.id = ?
");
$stmt->execute([$tarefaId]);
$tarefa = $stmt->fetch();

if (!$tarefa) {
    header('Location: index.php');
    exit;
}

$quadroId = (int)$tarefa['quadro_id'];
if (!pode_acessar_quadro($quadroId)) {
    $_SESSION['erro'] = 'Sem permissão para editar esta tarefa.';
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $tag = trim($_POST['tag'] ?? 'Pessoal');
    $prazo = trim($_POST['prazo'] ?? 'Hoje');
    $prioridade = (int)($_POST['prioridade'] ?? 3);
    $status = normalize_status((string)($_POST['status'] ?? 'todo'));
    $blocoId = filter_input(INPUT_POST, 'bloco_id', FILTER_VALIDATE_INT);

    if ($titulo === '' || !$blocoId) {
        $erro = 'Título e bloco são obrigatórios.';
    } else {
        $caminhoAnexo = $tarefa['caminho_anexo'];
        $arquivoNovo = null;
        $upload = $_FILES['anexo'] ?? null;

        if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 2 * 1024 * 1024) {
                $erro = 'Arquivo inválido ou maior que 2MB.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($upload['tmp_name']);
                $permitidos = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    'application/pdf' => 'pdf',
                ];

                if (!array_key_exists($mime, $permitidos)) {
                    $erro = 'Tipo de arquivo não permitido.';
                } else {
                    $pastaUploads = __DIR__ . '/uploads/';
                    if (!is_dir($pastaUploads) && !mkdir($pastaUploads, 0755, true) && !is_dir($pastaUploads)) {
                        $erro = 'Não foi possível preparar o armazenamento do anexo.';
                    } else {
                        $nomeUnico = bin2hex(random_bytes(16)) . '.' . $permitidos[$mime];
                        if (move_uploaded_file($upload['tmp_name'], $pastaUploads . $nomeUnico)) {
                            $arquivoNovo = 'uploads/' . $nomeUnico;
                            $caminhoAnexo = $arquivoNovo;
                        } else {
                            $erro = 'Não foi possível salvar o anexo.';
                        }
                    }
                }
            }
        } elseif (!empty($_POST['remover_anexo'])) {
            $caminhoAnexo = null;
        }

        if ($erro === '') {
            $stmt = $pdo->prepare(
                "UPDATE tarefas
                 SET titulo = ?, descricao = ?, tag = ?, prazo = ?, prioridade = ?, status = ?, bloco_id = ?, caminho_anexo = ?
                 WHERE id = ?"
            );

            try {
                $stmt->execute([
                    $titulo,
                    $descricao,
                    $tag ?: 'Pessoal',
                    $prazo ?: 'Hoje',
                    $prioridade,
                    $status,
                    $blocoId,
                    $caminhoAnexo,
                    $tarefaId,
                ]);
            } catch (PDOException $e) {
                if ($arquivoNovo !== null && is_file(__DIR__ . '/' . $arquivoNovo)) {
                    unlink(__DIR__ . '/' . $arquivoNovo);
                }
                throw $e;
            }

            $arquivoRemovido = $caminhoAnexo !== $tarefa['caminho_anexo'];
            $falhaAoExcluirArquivo = false;
            if ($arquivoRemovido && $tarefa['caminho_anexo']) {
                $arquivoAntigo = realpath(__DIR__ . '/' . $tarefa['caminho_anexo']);
                $pastaUploadsReal = realpath(__DIR__ . '/uploads');
                if (
                    $arquivoAntigo
                    && $pastaUploadsReal
                    && str_starts_with($arquivoAntigo, $pastaUploadsReal . DIRECTORY_SEPARATOR)
                    && is_file($arquivoAntigo)
                    && !unlink($arquivoAntigo)
                ) {
                    $falhaAoExcluirArquivo = true;
                }
            }

            $_SESSION['mensagem'] = $falhaAoExcluirArquivo
                ? 'Tarefa atualizada, mas não foi possível excluir o anexo anterior.'
                : 'Tarefa atualizada!';
            header('Location: bloco.php?id=' . (int)$tarefa['bloco_id']);
            exit;
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM blocos WHERE quadro_id = ? ORDER BY id ASC");
$stmt->execute([$quadroId]);
$blocos = $stmt->fetchAll();

$pageTitle = 'Editar Tarefa — Wheneri';
require __DIR__ . '/includes/header.php';
?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-4" style="background: var(--background);">
    <div class="card-soft p-4 p-md-5" style="max-width: 540px; width: 100%;">
        <h1 class="h3 fw-bold mb-4">Editar Tarefa</h1>
        <?php if ($erro): ?>
            <div class="alert alert-danger py-2 small"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label small fw-semibold">Título</label>
                <input type="text" name="titulo" class="form-control" value="<?= e($tarefa['titulo']) ?>" required>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Tag</label>
                    <input type="text" name="tag" class="form-control" value="<?= e($tarefa['tag'] ?? 'Pessoal') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Prazo</label>
                    <input type="text" name="prazo" class="form-control" value="<?= e($tarefa['prazo'] ?? 'Hoje') ?>">
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Prioridade</label>
                    <select name="prioridade" class="form-select">
                        <option value="5" <?= (int)$tarefa['prioridade'] >= 4 ? 'selected' : '' ?>>Prioridade Alta</option>
                        <option value="3" <?= (int)$tarefa['prioridade'] === 3 ? 'selected' : '' ?>>Prioridade Média</option>
                        <option value="1" <?= (int)$tarefa['prioridade'] <= 2 ? 'selected' : '' ?>>Prioridade Baixa</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Status</label>
                    <?php $stAtual = normalize_status((string)$tarefa['status']); ?>
                    <select name="status" class="form-select">
                        <option value="todo" <?= $stAtual === 'todo' ? 'selected' : '' ?>>Iniciado</option>
                        <option value="doing" <?= $stAtual === 'doing' ? 'selected' : '' ?>>Fazendo</option>
                        <option value="done" <?= $stAtual === 'done' ? 'selected' : '' ?>>Concluído</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Bloco</label>
                <select name="bloco_id" class="form-select" required>
                    <?php foreach ($blocos as $b): ?>
                        <option value="<?= (int)$b['id'] ?>" <?= (int)$b['id'] === (int)$tarefa['bloco_id'] ? 'selected' : '' ?>>
                            <?= e($b['titulo']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Descrição</label>
                <textarea name="descricao" class="form-control" rows="3"><?= e($tarefa['descricao'] ?? '') ?></textarea>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Anexo</label>
                <?php if (!empty($tarefa['caminho_anexo'])): ?>
                    <div class="mb-2">
                        <a href="<?= e($tarefa['caminho_anexo']) ?>" target="_blank" rel="noopener">
                            <?= e(basename($tarefa['caminho_anexo'])) ?>
                        </a>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" name="remover_anexo" value="1" class="form-check-input" id="remover-anexo">
                        <label class="form-check-label small" for="remover-anexo">Remover anexo atual</label>
                    </div>
                <?php endif; ?>
                <input type="file" name="anexo" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
                <div class="form-text">Imagens ou PDF, até 2MB. Um novo arquivo substitui o atual.</div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn-accent">Salvar</button>
                <a href="index.php" class="chip">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>