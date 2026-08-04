<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/data.php';

$pageTitle = 'Jeric Yambot — Digital Craftsman';
$pageDescription = 'Web & WordPress Developer, Website Optimization Specialist, and SEO Specialist with nine years of experience.';
$bodyClass = 'portfolio-page';
$showNav = true;
$showFooter = true;
$categories = ['All'];
foreach ($projects as $project) {
    if (!in_array($project['category'], $categories, true)) {
        $categories[] = $project['category'];
    }
}
require __DIR__ . '/includes/header.php';
?>
<div id="preloader" class="preloader" aria-hidden="true">
    <div class="preloader-glow"></div>
    <div class="preloader-center">
        <svg class="preloader-ring" viewBox="0 0 148 148" aria-hidden="true">
            <circle cx="74" cy="74" r="58" class="ring-track"></circle>
            <circle cx="74" cy="74" r="58" class="ring-progress" id="preloader-ring-progress"></circle>
        </svg>
        <div class="preloader-logo" id="preloader-logo"><span>J</span><span>E</span><span>K</span><span class="primary">.</span></div>
    </div>
    <div class="preloader-status">
        <div class="preloader-phrase"><span id="preloader-phrase"></span><span class="terminal-cursor"></span></div>
        <div class="preloader-meta"><span>loading</span><strong id="preloader-percent">0%</strong></div>
        <div class="preloader-line"><span id="preloader-line"></span></div>
    </div>
</div>
<a href="#about" class="skip-link">Skip to content</a>

<main>
    <section id="top" class="hero-section">
        <canvas id="particle-field" class="particle-field" aria-hidden="true"></canvas>
        <div class="hero-glow" id="hero-glow" aria-hidden="true"></div>
        <div class="container hero-grid">
            <div class="hero-copy">
                <div class="mono-label primary hero-status reveal"><span class="muted">// </span>system.online — freelance.available</div>
                <h1 class="hero-title" aria-label="Jeric Yambot">
                    <span>JERIC</span>
                    <span>YAMBOT</span>
                </h1>
                <p class="hero-intro reveal">
                    Web & WordPress Developer crafting sleek, high-performance digital experiences.
                    <span>9 years</span> at the intersection of clean code, sharp design, and search dominance.
                </p>
                <div class="hero-actions reveal">
                    <a href="#work" class="button button-primary magnetic">View Work <?= icon('arrow-down') ?></a>
                    <a href="#contact" class="button button-outline magnetic">Initiate Contact</a>
                </div>
                <div class="hero-details mono-label muted reveal">
                    <span><?= icon('map-pin') ?> Angeles City, PH</span>
                    <span><?= icon('mail') ?> jericyambot134@gmail.com</span>
                </div>
            </div>
            <div class="terminal-card glass-panel reveal">
                <div class="terminal-toolbar">
                    <span class="terminal-dot red"></span><span class="terminal-dot yellow"></span><span class="terminal-dot green"></span>
                    <span class="mono-label muted">jek@portfolio: ~</span>
                </div>
                <div class="terminal-body">
                    <?php
                    $terminalLines = [
                        ['whoami', 'jeric_yambot'],
                        ['role', 'Developer | Web Opt. Specialist'],
                        ['experience', '9yrs // shipping since 2017'],
                        ['langs', 'Php, Javascript, Jquery, Ajax, Css + HTML'],
                        ['status', 'accepting_freelance'],
                    ];
                    foreach ($terminalLines as $line):
                    ?>
                        <div class="terminal-line"><span class="primary">$</span><span class="muted"><?= e($line[0]) ?></span><span>→ <?= e($line[1]) ?></span></div>
                    <?php endforeach; ?>
                    <div class="terminal-line local-time-line"><span class="primary">$</span><span class="muted terminal-cursor">local_time</span><span id="local-time">--:--:-- · Asia/Manila</span></div>
                </div>
            </div>
        </div>
        <div class="scroll-cue"><span class="mono-label">Scroll</span><span></span></div>
    </section>

    <section id="about" class="section">
        <div class="container">
            <div class="section-label reveal"><span>01</span><i></i><strong>About / The Craftsman</strong></div>
            <div class="about-grid">
                <div class="portrait-wrap reveal">
                    <div class="portrait-frame">
                        <img src="<?= e(asset_url('images/profile.png')) ?>" alt="Jeric Yambot portrait" width="800" height="800">
                        <div class="portrait-gradient"></div>
                    </div>
                    <div class="est-badge glass-panel mono-label primary">EST. 2017</div>
                </div>
                <div class="about-copy">
                    <h2 class="section-title reveal">Building the web with <span>precision</span> since 2017.</h2>
                    <p class="muted reveal">The finest in Website Development, Search Engine Optimization, and professional graphic design. I let businesses shine with the latest design techniques contemporary technology has to offer — every project custom-designed, sleek, clean, and functional.</p>
                    <p class="muted reveal">A degree holder in Information Technology specialized in Web Application Development. I manage front-end and back-end development, generate plug-ins and themes, monitor performance, and develop optimization strategies that increase search engine rankings.</p>
                    <div class="about-actions reveal">
                        <a href="<?= e(site_url('cv')) ?>" class="button button-primary">View CV</a>
                        <a href="#contact" class="button button-outline">Let’s talk</a>
                    </div>
                    <div class="facts-grid">
                        <?php
                        $facts = [
                            ['briefcase', 'Freelance', 'Available'],
                            ['graduation', 'Degree', 'BS Information Technology'],
                            ['map-pin', 'Location', 'Angeles City, Pampanga'],
                            ['clock', 'Experience', '9 Years'],
                        ];
                        foreach ($facts as $fact):
                        ?>
                        <div class="fact-card glass-panel reveal">
                            <?= icon($fact[0]) ?>
                            <div><span class="mono-label muted"><?= e($fact[1]) ?></span><strong><?= e($fact[2]) ?></strong></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="stats-grid">
                <?php
                $stats = [[50, '+', 'Happy Clients'], [80, '+', 'Projects Shipped'], [9, '', 'Years Experience'], [1500, '+', 'Hours Support']];
                foreach ($stats as $stat):
                ?>
                    <div class="stat-card reveal"><strong><span class="count-up" data-count="<?= e($stat[0]) ?>">0</span><?= e($stat[1]) ?></strong><span class="mono-label muted"><?= e($stat[2]) ?></span></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="skills" class="section section-border">
        <div class="container">
            <div class="section-label reveal"><span>02</span><i></i><strong>Skills / Logic Stack</strong></div>
            <h2 class="section-title reveal">Proficiency, <span>quantified</span>.</h2>
            <p class="section-lead muted reveal">A well-rounded skill set spanning design, development, and performance — the full spectrum of bringing a digital vision to life.</p>
            <div class="skill-groups">
                <?php foreach ($skills as $group): ?>
                    <article class="skill-card glass-panel reveal">
                        <header><h3><?= e($group['name']) ?></h3><span class="mono-label primary"><?= e($group['tag']) ?></span></header>
                        <div class="skill-list">
                            <?php foreach ($group['items'] as $skill): ?>
                                <div class="skill-row">
                                    <div><span><?= e($skill['name']) ?></span><strong class="mono-label primary"><?= e($skill['level']) ?>%</strong></div>
                                    <div class="skill-track"><span data-level="<?= e($skill['level']) ?>"></span></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="experience" class="section section-border">
        <div class="container">
            <div class="section-label reveal"><span>03</span><i></i><strong>Experience / Curriculum Vitae</strong></div>
            <h2 class="section-title reveal">A track record of <span>shipping</span>.</h2>
            <p class="section-lead muted reveal">Six roles across printing, e-commerce, legal, and manufacturing — every one built around real business outcomes.</p>
            <div class="timeline">
                <?php foreach ($experiences as $experience): ?>
                    <article class="timeline-item reveal">
                        <span class="timeline-dot"></span>
                        <div class="timeline-meta">
                            <div class="mono-label primary"><?= icon('calendar') ?> <?= e($experience['period']) ?></div>
                            <h3><?= e($experience['role']) ?></h3>
                            <p class="muted"><?= icon('building') ?> <?= e($experience['org']) ?></p>
                        </div>
                        <div class="timeline-content glass-panel">
                            <ul>
                                <?php foreach ($experience['points'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?>
                            </ul>
                            <?php if (!empty($experience['links'])): ?>
                                <div class="timeline-links">
                                    <?php foreach ($experience['links'] as $link): ?>
                                        <a href="<?= e($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($link['label']) ?> <?= icon('external') ?></a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="education" class="section section-border">
        <div class="container">
            <div class="section-label reveal"><span>04</span><i></i><strong>Education / Certifications</strong></div>
            <h2 class="section-title reveal">Foundation & <span>continuous learning</span>.</h2>
            <div class="education-grid">
                <article class="education-card glass-panel reveal">
                    <span class="pill primary"><?= icon('graduation') ?> Education</span>
                    <h3>Bachelor of Science in Information Technology</h3>
                    <p class="primary">Major in Web Application Programming</p>
                    <div class="mono-label muted"><?= icon('calendar') ?> 2013 — 2017</div>
                    <p class="muted">Nueva Ecija University of Science and Technology</p>
                    <div class="award-list"><span><?= icon('award') ?> Gold Medalist — Baseball</span><span><?= icon('award') ?> Academic Scholar Awardee</span></div>
                </article>
                <div class="certificate-column">
                    <span class="mono-label muted"><span class="primary">//</span> training · seminars · certificates</span>
                    <div class="certificate-list">
                        <?php foreach ($certificates as $certificate): ?>
                            <article class="certificate-item reveal">
                                <span class="certificate-dot"><?= icon('badge-check') ?></span>
                                <div class="glass-panel">
                                    <header><span class="mono-label primary"><?= e($certificate['org']) ?></span><time class="mono-label muted"><?= e($certificate['date']) ?></time></header>
                                    <h4><?= e($certificate['title']) ?></h4>
                                    <p class="muted"><?= e($certificate['venue']) ?></p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="work" class="section section-border">
        <div class="container">
            <div class="section-label reveal"><span>05</span><i></i><strong>Work / Repository</strong></div>
            <div class="project-heading">
                <h2 class="section-title reveal">Selected <span>projects</span>.</h2>
                <div class="project-filters reveal" role="group" aria-label="Filter projects">
                    <?php foreach ($categories as $i => $category): ?>
                        <button type="button" data-filter="<?= e($category) ?>" class="<?= $i === 0 ? 'active' : '' ?>"><?= e($category) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="project-grid" id="project-grid">
                <?php foreach ($projects as $index => $project): ?>
                    <article class="project-card glass-panel reveal" data-category="<?= e($project['category']) ?>" data-project-index="<?= e($index) ?>" tabindex="0" role="button" aria-label="Open <?= e($project['title']) ?> project">
                        <div class="project-image">
                            <img src="<?= e($project['img']) ?>" alt="<?= e($project['title']) ?>" loading="lazy">
                            <span class="project-category mono-label primary"><?= e($project['category']) ?></span>
                            <?php if (count($project['gallery']) > 1): ?><span class="project-shots mono-label"><i></i><?= count($project['gallery']) ?> shots</span><?php endif; ?>
                            <span class="project-open"><?= icon('arrow-up-right') ?></span>
                        </div>
                        <div class="project-copy"><h3><?= e($project['title']) ?></h3><p class="muted"><?= e($project['desc']) ?></p><div class="tag-list"><?php foreach ($project['tags'] as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="behance" class="section section-border">
        <div class="container">
            <div class="section-label reveal"><span>06</span><i></i><strong>Behance / Case Studies</strong></div>
            <div class="behance-heading"><h2 class="section-title reveal">Selected <span>showcase</span>.</h2><a href="https://www.behance.net/jericyambot" target="_blank" rel="noopener noreferrer" class="mono-label primary">View full Behance <?= icon('external') ?></a></div>
            <div class="behance-grid">
                <?php foreach ($behanceProjects as $projectId): ?>
                    <div class="behance-frame glass-panel reveal"><iframe title="Behance project <?= e($projectId) ?>" src="https://www.behance.net/embed/project/<?= e($projectId) ?>?ilo0=1" loading="lazy" allowfullscreen></iframe></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="blog" class="section section-border">
        <div class="container">
            <div class="section-label reveal"><span>07</span><i></i><strong>Blog / Field Notes</strong></div>
            <h2 class="section-title reveal">Notes from the <span>workbench</span>.</h2>
            <div class="blog-grid">
                <?php foreach ($posts as $post): ?>
                    <a href="<?= e(site_url('blog/' . $post['slug'])) ?>" class="blog-card glass-panel reveal">
                        <div><span class="pill primary mono-label"><?= e($post['category']) ?></span><?= icon('arrow-up-right') ?></div>
                        <h3><?= e($post['title']) ?></h3>
                        <p class="muted"><?= e($post['excerpt']) ?></p>
                        <time class="mono-label muted"><?= e(format_date($post['date'])) ?></time>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="contact" class="section section-border contact-section">
        <div class="grid-overlay" aria-hidden="true"></div>
        <div class="container">
            <div class="section-label reveal"><span>08</span><i></i><strong>Contact / Secure Connection</strong></div>
            <div class="contact-grid">
                <div>
                    <h2 class="section-title reveal">Let’s make it <span>happen</span>.</h2>
                    <p class="muted reveal">Whether you have an existing site or you’re building from the ground up, I can design, develop, and implement a website that fits your brand. Freelance availability is open.</p>
                    <div class="contact-list">
                        <a href="mailto:jericyambot134@gmail.com" class="contact-item glass-panel reveal"><?= icon('mail') ?><span><small class="mono-label muted">Email</small><strong>jericyambot134@gmail.com</strong></span></a>
                        <a href="tel:+639762099678" class="contact-item glass-panel reveal"><?= icon('phone') ?><span><small class="mono-label muted">Phone</small><strong>+63 976 209 9678</strong></span></a>
                        <a href="https://www.behance.net/jericyambot" target="_blank" rel="noopener noreferrer" class="contact-item glass-panel reveal"><?= icon('globe') ?><span><small class="mono-label muted">Behance</small><strong>behance.net/jericyambot</strong></span></a>
                        <div class="contact-item glass-panel reveal"><?= icon('map-pin') ?><span><small class="mono-label muted">Location</small><strong>Angeles City, Pampanga</strong></span></div>
                    </div>
                </div>
                <div class="contact-form-card glass-panel reveal">
                    <header><?= icon('terminal') ?><span class="mono-label muted">deploy_form.php</span></header>
                    <form id="contact-form" action="<?= e(site_url('contact.php')) ?>" method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input class="honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <label><span class="mono-label muted">your_name</span><input type="text" name="name" placeholder="Jane Doe" required maxlength="100"></label>
                        <label><span class="mono-label muted">email_address</span><input type="email" name="email" placeholder="jane@company.com" required maxlength="190"></label>
                        <label><span class="mono-label muted">message</span><textarea name="message" rows="5" placeholder="Tell me about your project..." required maxlength="5000"></textarea></label>
                        <button type="submit" class="button button-primary contact-submit"><?= icon('send') ?><span>Deploy Message</span></button>
                        <p id="contact-status" class="contact-status" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="project-modal" id="project-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="project-modal-dialog glass-panel" role="document">
        <div class="modal-image-wrap">
            <img id="modal-image" src="" alt="">
            <div class="modal-image-overlay"></div>
            <button type="button" class="modal-close" aria-label="Close project"><?= icon('x') ?></button>
            <button type="button" class="modal-prev" aria-label="Previous image"><?= icon('chevron-left') ?></button>
            <button type="button" class="modal-next" aria-label="Next image"><?= icon('chevron-right') ?></button>
            <span class="modal-count mono-label" id="modal-count"></span>
        </div>
        <div class="modal-thumbs" id="modal-thumbs"></div>
        <div class="modal-copy">
            <span class="mono-label primary" id="modal-category"></span>
            <h3 id="modal-title"></h3>
            <p class="muted" id="modal-description"></p>
            <div class="tag-list" id="modal-tags"></div>
            <a href="#" target="_blank" rel="noopener noreferrer" class="button button-primary" id="modal-link">Visit Live Site <?= icon('external') ?></a>
        </div>
    </div>
</div>

<script>
window.PORTFOLIO_PROJECTS = <?= json_encode($projects, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
