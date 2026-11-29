<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

http_response_code(404);
$pageTitle = 'Wheneri — Tarefas';
require __DIR__ . '/includes/header.php';
?>
<div class="app-shell min-vh-100 d-flex align-items-center justify-content-center px-4">
    <div class="text-center" style="max-width: 28rem;">
        <h1 class="display-1 fw-bold">404</h1>
        <h2 class="mt-4 h4 fw-semibold">Page not found</h2>
        <p class="mt-2 small text-muted-foreground">The page you're looking for doesn't exist or has been moved.</p>
        <div class="mt-4">
            <a href="index.php" class="btn-accent">Go home</a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
