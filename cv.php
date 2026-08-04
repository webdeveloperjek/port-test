<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/data.php';

$pageTitle = 'CV — Jeric Castillo Yambot';
$pageDescription = 'Curriculum vitae of Jeric Castillo Yambot, Web and WordPress Developer.';
$bodyClass = 'resume-page';
$showNav = false;
$showFooter = false;
require __DIR__ . '/includes/header.php';

$contact = [
    ['Phone', '+63 976 209 9678'],
    ['Email', 'jericyambot134@gmail.com'],
    ['Location', 'Angeles City, Pampanga, PH'],
    ['Behance', 'behance.net/jericyambot'],
];
$resumeSkills = [
    'HTML5, CSS/SASS, Bootstrap, JavaScript/jQuery, React',
    'PHP, WordPress (custom plugins & themes), WooCommerce & extensions',
    'SEO (Yoast), Programmatic SEO, Semrush, Core Web Vitals, Schema/LLMS.txt',
    'Photoshop, Illustrator, Figma, Thrive Architect, Elementor, Divi, SquareSpace',
];
?>
<main class="resume-shell">
    <div class="resume-actions print-hide">
        <a href="<?= e(site_url()) ?>"><?= icon('arrow-left') ?> Back to portfolio</a>
        <button type="button" onclick="window.print()"><?= icon('download') ?> Save as PDF</button>
    </div>
    <article class="resume-paper">
        <header class="resume-header">
            <h1>Jeric Castillo Yambot</h1>
            <p>Web &amp; WordPress Developer · Website Optimization Specialist · On-Page / Technical SEO</p>
            <div class="resume-contact">
                <?php foreach ($contact as $item): ?><div><strong><?= e($item[0]) ?></strong><span><?= e($item[1]) ?></span></div><?php endforeach; ?>
            </div>
        </header>

        <section class="resume-section">
            <h2>Summary</h2>
            <p>Innovative and deadline-driven WordPress Developer with 9 years of experience designing and developing user-centered websites and graphics — from initial concept to final, polished deliverable. Specialized in custom WordPress/WooCommerce builds, performance optimization, and technical SEO.</p>
        </section>

        <section class="resume-section">
            <h2>Experience</h2>
            <div class="resume-timeline">
                <?php foreach ($experiences as $experience): ?>
                    <article>
                        <header><h3><?= e(str_replace('Full-time', 'Fulltime', $experience['role'])) ?></h3><time><?= e($experience['period']) ?></time></header>
                        <p class="resume-org"><?= e($experience['org']) ?></p>
                        <ul><?php foreach ($experience['points'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?></ul>
                        <?php if ($experience['links']): ?><div class="resume-links"><?php foreach ($experience['links'] as $link): ?><a href="<?= e($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($link['label']) ?> <?= icon('external') ?></a><?php endforeach; ?></div><?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <div class="resume-columns">
            <section class="resume-section">
                <h2>Education</h2>
                <div class="resume-bordered">
                    <h3>BS in Information Technology</h3>
                    <p>Major in Web Application Programming</p>
                    <time>2013 — 2017</time>
                    <p>Nueva Ecija University of Science and Technology</p>
                    <ul><li>Gold Medalist — Baseball</li><li>Academic Scholar Awardee</li></ul>
                </div>
            </section>
            <section class="resume-section">
                <h2>Certificates</h2>
                <ul class="resume-certificates">
                    <?php foreach ($certificates as $certificate): ?><li><strong><?= e($certificate['org']) ?></strong> — <?= e($certificate['title']) ?><time><?= e($certificate['date']) ?></time></li><?php endforeach; ?>
                </ul>
            </section>
        </div>

        <section class="resume-section">
            <h2>Core Skills</h2>
            <ul><?php foreach ($resumeSkills as $skill): ?><li><?= e($skill) ?></li><?php endforeach; ?></ul>
        </section>
    </article>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
