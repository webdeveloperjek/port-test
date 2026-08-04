<?php
declare(strict_types=1);
require __DIR__ . '/includes/functions.php';
http_response_code(404);
$pageTitle = 'Page not found — Jeric Yambot';
$pageDescription = 'The requested page could not be found.';
$bodyClass = 'blog-post-page';
$showNav = false;
$showFooter = false;
require __DIR__ . '/includes/header.php';
?>
<canvas class="code-background" data-code-background aria-hidden="true"></canvas>
<main class="not-found-shell"><h1>404</h1><p class="muted">The requested page could not be found.</p><a href="<?= e(site_url()) ?>" class="mono-label primary"><?= icon('arrow-left') ?> Back home</a></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
