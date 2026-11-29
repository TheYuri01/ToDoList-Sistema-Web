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

if ($tarefa && pode_acessar_quadro((int)$tarefa['quadro_id'])) {
    if ($tarefa['caminho_anexo']) {
        $arq = realpath(__DIR__ . '/' . $tarefa['caminho_anexo']);
        $base = realpath(__DIR__ . '/uploads');
        if ($arq && $base && str_starts_with($arq, $base) && is_file($arq)) {
            unlink($arq);
        }
    }
    $pdo->prepare("DELETE FROM tarefas WHERE id = ?")->execute([$tarefaId]);
    $_SESSION['mensagem'] = 'Tarefa excluída.';
}

header('Location: bloco.php?id=' . (int)$tarefa['bloco_id']);
exit;