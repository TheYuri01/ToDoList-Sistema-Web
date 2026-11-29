<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$status = normalize_status((string)($_GET['status'] ?? 'todo'));

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT t.id, q.id AS quadro_id
    FROM tarefas t
    JOIN blocos b ON b.id = t.bloco_id
    JOIN quadros q ON q.id = b.quadro_id
    WHERE t.id = ?
");
$stmt->execute([$id]);
$tarefa = $stmt->fetch();

if ($tarefa && pode_acessar_quadro((int)$tarefa['quadro_id'])) {
    $pdo->prepare("UPDATE tarefas SET status = ? WHERE id = ?")->execute([$status, $id]);
}

$voltar = $_GET['voltar'] ?? 'index';
$blocoRedirect = filter_input(INPUT_GET, 'bloco_id', FILTER_VALIDATE_INT);
if ($voltar === 'bloco' && $blocoRedirect) {
    header('Location: bloco.php?id=' . $blocoRedirect);
} elseif ($voltar === 'quadro' && $tarefa) {
    header('Location: quadro.php?id=' . (int)$tarefa['quadro_id']);
} else {
    header('Location: index.php');
}
exit;