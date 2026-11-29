<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$usuarioId = (int)$_SESSION['usuario_id'];
$isIA = isset($_POST['acao_ia']) && $_POST['acao_ia'] === '1';
$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$tag = trim($_POST['tag'] ?? 'Pessoal');
$prazo = trim($_POST['prazo'] ?? 'Hoje');
$blocoId = filter_input(INPUT_POST, 'bloco_id', FILTER_VALIDATE_INT);
$quadroId = filter_input(INPUT_POST, 'quadro_id', FILTER_VALIDATE_INT);
$status = normalize_status((string)($_POST['status'] ?? 'todo'));
$prioridade = (int)($_POST['prioridade'] ?? 3);

if (!in_array($prioridade, [1, 3, 5], true)) {
    $prioridade = $prioridade >= 4 ? 5 : ($prioridade <= 2 ? 1 : 3);
}

if ($titulo === '') {
    $_SESSION['erro'] = 'O título é obrigatório.';
    header('Location: index.php');
    exit;
}

if ($isIA) {
    $quadroId = filter_input(INPUT_POST, 'quadro_id', FILTER_VALIDATE_INT);
    $blocoId = filter_input(INPUT_POST, 'bloco_id', FILTER_VALIDATE_INT);

    if (!$quadroId || !$blocoId || !pode_acessar_quadro((int)$quadroId)) {
        $_SESSION['erro'] = 'Bloco inválido para organizar tarefas.';
        header('Location: meus_quadros.php');
        exit;
    }

    $organizadas = organize_prompt_tasks($titulo);
    if (empty($organizadas)) {
        $organizadas = [[
            'title' => $titulo,
            'emoji' => '✨',
            'tag' => 'Pessoal',
            'priority' => 3,
            'when' => 'Hoje',
            'status' => 'todo',
        ]];
    }

    $stmt = $pdo->prepare(
        "INSERT INTO tarefas (titulo, emoji, tag, prioridade, prazo, status, bloco_id)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    foreach ($organizadas as $item) {
        $stmt->execute([
            $item['title'], $item['emoji'], $item['tag'], $item['priority'], $item['when'], $item['status'], $blocoId
        ]);
    }

    $_SESSION['feedback_ai'] = "Organizei " . count($organizadas) . " tarefa(s) por prioridade:\n" .
        implode("\n", array_map(fn($i) => $i['emoji'] . ' ' . $i['title'], $organizadas));

    header("Location: bloco.php?id=$blocoId");
    exit;
}

if (!$quadroId || !$blocoId || !pode_acessar_quadro((int)$quadroId)) {
    $_SESSION['erro'] = 'Quadro ou bloco inválido.';
    header('Location: index.php');
    exit;
}

$caminhoAnexo = null;
if (isset($_FILES['anexo']) && $_FILES['anexo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $arquivo = $_FILES['anexo'];
    if ($arquivo['error'] !== UPLOAD_ERR_OK || $arquivo['size'] > 2 * 1024 * 1024) {
        $_SESSION['erro'] = 'Arquivo inválido ou maior que 2MB.';
        header("Location: quadro.php?id=$quadroId");
        exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($arquivo['tmp_name']);
    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'];
    if (!array_key_exists($mime, $permitidos)) {
        $_SESSION['erro'] = 'Tipo de arquivo não permitido.';
        header("Location: quadro.php?id=$quadroId");
        exit;
    }

    $pastaUploads = __DIR__ . '/uploads/';
    if (!is_dir($pastaUploads)) mkdir($pastaUploads, 0755, true);

    $nomeUnico = bin2hex(random_bytes(16)) . '.' . $permitidos[$mime];
    if (move_uploaded_file($arquivo['tmp_name'], $pastaUploads . $nomeUnico)) {
        $caminhoAnexo = 'uploads/' . $nomeUnico;
    }
}

$stmt = $pdo->prepare(
    "INSERT INTO tarefas (titulo, descricao, emoji, tag, prioridade, prazo, status, caminho_anexo, bloco_id)
     VALUES (?, ?, '✨', ?, ?, ?, ?, ?, ?)"
);
$stmt->execute([$titulo, $descricao, $tag ?: 'Pessoal', $prioridade, $prazo ?: 'Hoje', $status, $caminhoAnexo, $blocoId]);

$_SESSION['mensagem'] = 'Tarefa adicionada!';
$destino = $_POST['origem'] ?? 'index';
if ($destino === 'bloco') {
    header("Location: bloco.php?id=$blocoId");
} elseif ($destino === 'quadro') {
    header("Location: quadro.php?id=$quadroId");
} else {
    header('Location: index.php');
}
exit;