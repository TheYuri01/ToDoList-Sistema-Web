<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require __DIR__ . '/includes/auth.php';
require_login();

$quadroId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$quadroId || !pode_acessar_quadro($quadroId)) {
    $_SESSION['erro'] = 'Quadro inválido ou sem permissão.';
    header('Location: meus_quadros.php');
    exit;
}

$pdo->prepare("DELETE FROM quadros WHERE id = ?")->execute([$quadroId]);
$_SESSION['mensagem'] = 'Quadro excluído com sucesso.';
header('Location: meus_quadros.php');
exit;