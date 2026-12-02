<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$blocoId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$blocoId) {
    header('Location: meus_quadros.php');
    exit;
}

$stmt = $pdo->prepare("SELECT quadro_id FROM blocos WHERE id = ?");
$stmt->execute([$blocoId]);
$quadroId = $stmt->fetchColumn();

if (!$quadroId || !pode_acessar_quadro((int)$quadroId)) {
    $_SESSION['erro'] = 'Bloco inválido ou sem permissão.';
    header('Location: meus_quadros.php');
    exit;
}

$pdo->prepare("DELETE FROM blocos WHERE id = ?")->execute([$blocoId]);
$_SESSION['mensagem'] = 'Bloco excluído com sucesso.';
header("Location: quadro.php?id=" . (int)$quadroId);
exit;