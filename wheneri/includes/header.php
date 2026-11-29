<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Wheneri — Tarefas';
$pageDescription = $pageDescription ?? 'Gerencie suas tarefas diárias com IA.';
$accentColor = $_SESSION['accent_color'] ?? 'oklch(0.88 0.16 95)';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/app.css?v=3" rel="stylesheet">
    <script>
        try {
            if (localStorage.getItem("wheneri-theme") === "dark") {
                document.documentElement.classList.add("dark");
            }
        } catch (e) {}
    </script>
</head>
<body style="--primary: <?= e($accentColor) ?>; --ring: <?= e($accentColor) ?>;">