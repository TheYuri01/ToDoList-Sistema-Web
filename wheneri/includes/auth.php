<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

function is_logged_in(): bool
{
    return isset($_SESSION['usuario_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function is_admin(): bool
{
    return isset($_SESSION['usuario_adm']) && $_SESSION['usuario_adm'] === true;
}

function pode_acessar_quadro(int $quadroId): bool
{
    global $pdo;
    if (!is_logged_in()) return false;
    if (is_admin()) return true;

    $stmt = $pdo->prepare("SELECT usuario_id FROM quadros WHERE id = ?");
    $stmt->execute([$quadroId]);
    $dono = $stmt->fetchColumn();

    return $dono !== false && (int)$dono === (int)$_SESSION['usuario_id'];
}

function ensure_default_board(PDO $pdo, int $usuarioId): array
{
    $stmt = $pdo->prepare("
        SELECT b.id AS bloco_id, q.id AS quadro_id
        FROM blocos b
        JOIN quadros q ON q.id = b.quadro_id
        WHERE q.usuario_id = ?
        ORDER BY q.id ASC, b.id ASC
        LIMIT 1
    ");
    $stmt->execute([$usuarioId]);
    $row = $stmt->fetch();

    if ($row) {
        return ['quadro_id' => (int)$row['quadro_id'], 'bloco_id' => (int)$row['bloco_id']];
    }

    // Verifica se o usuário já tem pelo menos um quadro
    $stmtQ = $pdo->prepare("SELECT id FROM quadros WHERE usuario_id = ? ORDER BY id ASC LIMIT 1");
    $stmtQ->execute([$usuarioId]);
    $quadroId = $stmtQ->fetchColumn();

    if (!$quadroId) {
        $pdo->prepare("INSERT INTO quadros (titulo, usuario_id) VALUES ('Geral', ?)")->execute([$usuarioId]);
        $quadroId = (int)$pdo->lastInsertId();
    } else {
        $quadroId = (int)$quadroId;
    }

    // Cria 1 bloco apenas quando necessário para receber tarefas rápidas do index.php
    $pdo->prepare("INSERT INTO blocos (titulo, quadro_id) VALUES ('Geral', ?)")->execute([$quadroId]);
    $blocoId = (int)$pdo->lastInsertId();

    return ['quadro_id' => $quadroId, 'bloco_id' => $blocoId];
}