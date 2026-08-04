<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/data.php';

$slug = trim((string) ($_GET['slug'] ?? ''), '/');
$post = $posts[$slug] ?? null;

if ($post === null) {
    http_response_code(404);
    $pageTitle = 'Post not found — Jeric Yambot';
    $pageDescription = 'The requested article could not be found.';
    $bodyClass = 'blog-post-page';
    $showNav = false;
    $showFooter = false;
    require __DIR__ . '/includes/header.php';
    ?>
    <canvas class="code-background" data-code-background aria-hidden="true"></canvas>
    <main class="not-found-shell">
        <h1>Post not found</h1>
        <a href="<?= e(site_url()) ?>" class="mono-label primary"><?= icon('arrow-left') ?> Back home</a>
    </main>
    <?php require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $post['title'] . ' — Jeric Yambot';
$pageDescription = $post['excerpt'];
$bodyClass = 'blog-post-page';
$showNav = false;
$showFooter = false;
$more = [];
foreach ($posts as $candidate) {
    if ($candidate['slug'] !== $slug) {
        $more[] = $candidate;
    }
    if (count($more) === 2) {
        break;
    }
}
require __DIR__ . '/includes/header.php';
?>
<canvas class="code-background" data-code-background aria-hidden="true"></canvas>
<main class="article-shell">
    <a href="<?= e(site_url()) ?>" class="article-back mono-label muted"><?= icon('arrow-left') ?> Back to home</a>
    <span class="pill primary mono-label"><?= e($post['category']) ?></span>
    <h1><?= e($post['title']) ?></h1>
    <time class="mono-label muted"><?= e(format_date($post['date'], 'F j, Y')) ?></time>
    <article class="article-content"><?= $post['content'] ?></article>
    <?php if ($more): ?>
        <section class="more-notes">
            <h2 class="mono-label muted">More notes</h2>
            <div>
                <?php foreach ($more as $item): ?>
                    <a href="<?= e(site_url('blog/' . $item['slug'])) ?>" class="glass-panel"><span><?= e($item['title']) ?></span><?= icon('arrow-up-right') ?></a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
