<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$tarefaId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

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

if (!$tarefa || !pode_acessar_quadro((int)$tarefa['quadro_id'])) {
    $_SESSION['erro'] = 'Tarefa inválida ou sem permissão.';
    header('Location: index.php');
    exit;
}

if ($tarefa['caminho_anexo'] && file_exists(__DIR__ . '/' . $tarefa['caminho_anexo'])) {
    unlink(__DIR__ . '/' . $tarefa['caminho_anexo']);
}

$pdo->prepare("DELETE FROM tarefas WHERE id = ?")->execute([$tarefaId]);

$_SESSION['mensagem'] = 'Tarefa excluída com sucesso.';
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit;