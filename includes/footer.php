<?php
declare(strict_types=1);
$showFooter = $showFooter ?? true;
?>
<?php if ($showFooter): ?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a href="#top" class="brand">JEK<span>.</span></a>
            <p class="mono-label muted footer-copy">© <?= date('Y') ?> Jeric Yambot — Digital Craftsman</p>
        </div>
        <div class="social-links">
            <a href="https://github.com/webdeveloperjek" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><?= icon('github') ?></a>
            <a href="https://www.behance.net/jericyambot" target="_blank" rel="noopener noreferrer" aria-label="Behance"><?= icon('globe') ?></a>
            <a href="#" aria-label="LinkedIn"><?= icon('linkedin') ?></a>
            <a href="mailto:jericyambot134@gmail.com" aria-label="Email"><?= icon('mail') ?></a>
        </div>
        <a href="#top" class="back-to-top">Back to top <?= icon('arrow-up') ?></a>
    </div>
</footer>
<?php endif; ?>
<script src="<?= e(asset_url('js/app.js')) ?>" defer></script>
</body>
</html>
