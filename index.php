<?php
$site = [
    'name' => 'Simran Saini',
    'role' => 'Software Engineer',
    'headline' => 'Engineering resilient PHP systems with a cinematic frontend edge.',
    'statement' => 'Core PHP specialist building elegant, database-driven web products with strong logic, polished UX, and product-minded execution.',
    'intro' => 'I design and build feature-rich digital systems that feel smooth on the surface and solid underneath, from backend architecture and admin workflows to premium single-page experiences.',
];

$navigation = [
    ['id' => 'hero', 'label' => 'Home'],
    ['id' => 'about', 'label' => 'About'],
    ['id' => 'skills', 'label' => 'Skills'],
    ['id' => 'experience', 'label' => 'What I Do'],
    ['id' => 'projects', 'label' => 'Projects'],
    ['id' => 'strengths', 'label' => 'Strengths'],
    ['id' => 'contact', 'label' => 'Contact'],
];

$heroMetrics = [
    ['value' => 'Core PHP', 'label' => 'Primary engineering strength'],
    ['value' => 'Full Cycle', 'label' => 'From logic design to polished UI'],
    ['value' => 'Product Ready', 'label' => 'Built for recruiters, founders, and teams'],
];

$skillOrbit = [
    'PHP',
    'MySQL',
    'JavaScript',
    'jQuery',
    'HTML',
    'CSS',
    'Bootstrap',
    'API Integration',
];

$skills = [
    [
        'title' => 'Core PHP Architecture',
        'description' => 'My strongest area. I build structured PHP applications with clean logic flow, scalable modules, reusable patterns, and real-world maintainability.',
        'level' => 96,
    ],
    [
        'title' => 'Database-Driven Systems',
        'description' => 'Designing MySQL-backed products, admin workflows, reports, and dynamic business data structures that stay reliable under real usage.',
        'level' => 91,
    ],
    [
        'title' => 'Dynamic Interfaces',
        'description' => 'Using JavaScript, jQuery, HTML, CSS, and Bootstrap to create smooth interactions, validation flows, dashboards, and responsive frontends.',
        'level' => 88,
    ],
    [
        'title' => 'API & Integration Logic',
        'description' => 'Connecting products with external services, handling data exchange, syncing systems, and building custom workflow automations.',
        'level' => 84,
    ],
    [
        'title' => 'Admin Panels & Tools',
        'description' => 'Creating operator-focused panels, internal tools, role-based views, CRUD flows, analytics surfaces, and practical user management.',
        'level' => 90,
    ],
    [
        'title' => 'Forms, Surveys & Logic Engines',
        'description' => 'Developing multi-step forms, survey systems, conditional experiences, and logic-heavy backend processes with a strong UX layer.',
        'level' => 89,
    ],
];

$services = [
    [
        'title' => 'Backend Development',
        'copy' => 'I shape backend systems that are stable, readable, and built around real business workflows instead of temporary shortcuts.',
    ],
    [
        'title' => 'Dynamic Web Applications',
        'copy' => 'From login areas to product modules and data-heavy interfaces, I build applications that stay fast, useful, and maintainable.',
    ],
    [
        'title' => 'Business Logic Engineering',
        'copy' => 'I translate messy requirements into clear flows, dependable validation, decision trees, and structured code execution.',
    ],
    [
        'title' => 'Database-Centric Features',
        'copy' => 'I build systems where the data layer, backend logic, and frontend behavior all work together intentionally.',
    ],
    [
        'title' => 'Custom Tools & Dashboards',
        'copy' => 'Internal platforms, admin areas, and operational tools are a major strength because I focus on clarity, speed, and usability.',
    ],
    [
        'title' => 'Feature-Rich Product Delivery',
        'copy' => 'I enjoy taking ownership of product features end to end so ideas become shipped functionality with polish.',
    ],
];

$projects = [
    [
        'tag' => 'Operations Suite',
        'title' => 'PulseOps Admin Suite',
        'description' => 'A command-center style admin product for managing leads, approvals, reports, and daily business operations from one backend.',
        'stack' => ['Core PHP', 'MySQL', 'jQuery', 'Bootstrap'],
        'cta' => 'Discuss Similar Build',
        'href' => '#contact',
    ],
    [
        'tag' => 'Survey Engine',
        'title' => 'InsightFlow Dynamic Forms',
        'description' => 'A smart form and survey platform with branching logic, validation states, analytics capture, and flexible configuration handling.',
        'stack' => ['PHP', 'JavaScript', 'AJAX', 'CSS'],
        'cta' => 'Explore Workflow',
        'href' => '#contact',
    ],
    [
        'tag' => 'Business Platform',
        'title' => 'Client Orbit Dashboard',
        'description' => 'A business dashboard experience for monitoring client data, task pipelines, and activity summaries through clean modules and fast interactions.',
        'stack' => ['Core PHP', 'MySQL', 'HTML', 'API Integration'],
        'cta' => 'Plan a Project',
        'href' => '#contact',
    ],
];

$strengths = [
    'Strong logic building with a practical engineering mindset',
    'Clean backend thinking focused on stability and maintainability',
    'Ability to turn complex requirements into clear user flows',
    'Comfort owning features from idea to shipped implementation',
    'Fast learning with product awareness and delivery discipline',
    'Balanced attention to both technical depth and interface quality',
];

$contactLinks = [
    ['label' => 'Email', 'value' => 'hello@simransaini.dev', 'href' => 'mailto:hello@simransaini.dev'],
    ['label' => 'LinkedIn', 'value' => 'linkedin.com/in/simransaini', 'href' => 'https://linkedin.com/in/simransaini'],
    ['label' => 'GitHub', 'value' => 'github.com/simransaini', 'href' => 'https://github.com/simransaini'],
    ['label' => 'Phone', 'value' => '+91 90000 00000', 'href' => 'tel:+919000000000'],
];

$formState = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => '',
];

$formErrors = [];
$formSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formState as $field => $defaultValue) {
        $formState[$field] = trim($_POST[$field] ?? '');
    }

    if ($formState['name'] === '') {
        $formErrors['name'] = 'Please enter your name.';
    }

    if ($formState['email'] === '' || !filter_var($formState['email'], FILTER_VALIDATE_EMAIL)) {
        $formErrors['email'] = 'Please enter a valid email address.';
    }

    if ($formState['subject'] === '') {
        $formErrors['subject'] = 'Please add a subject.';
    }

    if ($formState['message'] === '' || strlen($formState['message']) < 20) {
        $formErrors['message'] = 'Please share at least 20 characters so I can understand the project.';
    }

    if (!$formErrors) {
        $formSuccess = 'Thanks for reaching out. This portfolio demo captured your message successfully and is ready to be connected to mail or CRM handling.';
        $formState = [
            'name' => '',
            'email' => '',
            'subject' => '',
            'message' => '',
        ];
    }
}

function esc($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc($site['name']); ?> | <?php echo esc($site['role']); ?></title>
    <meta name="description" content="<?php echo esc($site['statement']); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <canvas class="scene-particles" id="sceneParticles" aria-hidden="true"></canvas>
    <div class="scene-grid" aria-hidden="true"></div>
    <div class="ambient ambient-one" aria-hidden="true"></div>
    <div class="ambient ambient-two" aria-hidden="true"></div>
    <div class="ambient ambient-three" aria-hidden="true"></div>

    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a class="brand" href="#hero" aria-label="Go to hero section">
                <span class="brand-mark">SS</span>
                <span class="brand-copy">
                    <strong><?php echo esc($site['name']); ?></strong>
                    <small><?php echo esc($site['role']); ?></small>
                </span>
            </a>

            <nav class="main-nav" aria-label="Primary">
                <?php foreach ($navigation as $item): ?>
                    <a href="#<?php echo esc($item['id']); ?>" data-nav-link="<?php echo esc($item['id']); ?>">
                        <?php echo esc($item['label']); ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <a class="header-cta" href="#contact">Let&apos;s Build</a>
        </div>
    </header>

    <div class="guide-stage" id="guideStage" aria-hidden="true">
        <div class="guide-message glass-panel">
            <span class="guide-eyebrow" id="guideEyebrow">Hero Interface</span>
            <h3 id="guideTitle">Launch Sequence</h3>
            <p id="guideDescription">A guided look through Simran&apos;s work, strengths, and product-thinking approach.</p>
        </div>

        <div class="guide-avatar-wrap">
            <div class="guide-rings"></div>
            <div class="guide-glow"></div>
            <div class="guide-shadow"></div>

            <div class="robot-guide">
                <div class="robot-back-layer"></div>
                <div class="robot-head">
                    <span class="robot-ear left"></span>
                    <span class="robot-ear right"></span>
                    <span class="robot-crown"></span>
                    <div class="robot-face">
                        <span class="eye left"></span>
                        <span class="eye right"></span>
                        <span class="cheek left"></span>
                        <span class="cheek right"></span>
                        <span class="mouth"></span>
                    </div>
                </div>
                <div class="robot-neck"></div>
                <div class="robot-body">
                    <span class="shoulder-line"></span>
                    <span class="chest-core"></span>
                    <span class="arm left"></span>
                    <span class="arm right"></span>
                    <span class="forearm left"></span>
                    <span class="forearm right"></span>
                    <span class="hand left"></span>
                    <span class="hand right"></span>
                    <span class="waist-light"></span>
                    <span class="panel-skirt"></span>
                </div>
                <div class="robot-lower">
                    <span class="leg left"></span>
                    <span class="leg right"></span>
                </div>
            </div>

            <div class="guide-platform">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    <main>
        <section
            id="hero"
            class="story-section hero-section"
            data-guide-align="right"
            data-guide-eyebrow="Hero Interface"
            data-guide-title="Launch Sequence"
            data-guide-description="A guided look through Simran&apos;s work, strengths, and product-thinking approach."
        >
            <div class="container hero-layout">
                <div class="hero-copy reveal">
                    <span class="section-kicker">Software Engineer • Core PHP Specialist</span>
                    <h1><?php echo esc($site['headline']); ?></h1>
                    <p class="lead"><?php echo esc($site['statement']); ?></p>
                    <p class="hero-intro"><?php echo esc($site['intro']); ?></p>

                    <div class="hero-actions">
                        <a class="btn btn-primary" href="#projects">View Projects</a>
                        <a class="btn btn-secondary" href="#contact">Contact Me</a>
                    </div>

                    <div class="hero-metrics">
                        <?php foreach ($heroMetrics as $metric): ?>
                            <article class="metric-card glass-panel tilt-card">
                                <strong><?php echo esc($metric['value']); ?></strong>
                                <span><?php echo esc($metric['label']); ?></span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="hero-visual reveal">
                    <div class="spotlight-card glass-panel tilt-card">
                        <div class="spotlight-topline">
                            <span class="pulse-dot"></span>
                            <span>Personal Brand System</span>
                        </div>
                        <h2><?php echo esc($site['name']); ?></h2>
                        <p>Modern engineering presence with premium visuals, backend confidence, and frontend sensitivity.</p>
                        <div class="spotlight-stack">
                            <span>Core PHP</span>
                            <span>Dynamic Systems</span>
                            <span>Premium UI</span>
                            <span>Problem Solving</span>
                        </div>
                    </div>

                    <div class="hero-badge glass-panel reveal">
                        <span>Focused on real systems</span>
                        <strong>Backend clarity. Product thinking. Polished delivery.</strong>
                    </div>
                </div>
            </div>

            <a class="scroll-cue" href="#about" aria-label="Scroll to about section">
                <span></span>
                <small>Scroll the story</small>
            </a>
        </section>

        <section
            id="about"
            class="story-section"
            data-guide-align="center"
            data-guide-eyebrow="About Simran"
            data-guide-title="System Identity"
            data-guide-description="A software engineer focused on real problem solving, system thinking, and clean product execution."
        >
            <div class="container section-shell">
                <div class="section-heading reveal">
                    <span class="section-kicker">About Me</span>
                    <h2>Engineering with logic first, then shaping the experience to feel effortless.</h2>
                    <p>I enjoy building systems that do real work: workflows, admin tools, dynamic modules, data handling, and feature-rich products that need both structure and usability. My approach is grounded, modern, and delivery-focused.</p>
                </div>

                <div class="about-grid">
                    <article class="about-card glass-panel reveal tilt-card">
                        <h3>How I Work</h3>
                        <p>I like clarity in architecture, smooth user journeys, and code that supports growth instead of fighting it later.</p>
                        <ul class="detail-list">
                            <li>Translate business needs into clean logic flows</li>
                            <li>Design backend-first systems with frontend polish</li>
                            <li>Build solutions that remain practical for real teams</li>
                        </ul>
                    </article>

                    <article class="about-card quote-card glass-panel reveal">
                        <span class="quote-label">Current mindset</span>
                        <blockquote>
                            I build digital products that are dependable underneath and memorable on the surface.
                        </blockquote>
                        <p>That balance is what makes a portfolio, a product, or a business tool feel serious.</p>
                    </article>
                </div>
            </div>
        </section>

        <section
            id="skills"
            class="story-section"
            data-guide-align="left"
            data-guide-eyebrow="Skill Engine"
            data-guide-title="Capability Matrix"
            data-guide-description="Core PHP leads the stack, supported by strong database work, dynamic interfaces, and product-oriented execution."
        >
            <div class="container section-shell">
                <div class="section-heading reveal">
                    <span class="section-kicker">Skills</span>
                    <h2>Built around strong Core PHP, expanded by practical full-stack delivery.</h2>
                    <p>I bring backend confidence, dynamic UI capability, and systems thinking together so features are both functional and production-ready.</p>
                </div>

                <div class="skills-layout">
                    <div class="skill-orbit-card glass-panel reveal">
                        <div class="orbit-core">
                            <span class="core-label">Primary Strength</span>
                            <strong>Core PHP</strong>
                            <small>Robust logic, modular structure, real-world maintainability</small>
                        </div>

                        <div class="orbit-track">
                            <?php foreach ($skillOrbit as $index => $orbitSkill): ?>
                                <span class="orbit-pill orbit-pill-<?php echo esc((string) ($index + 1)); ?>">
                                    <?php echo esc($orbitSkill); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="skills-grid">
                        <?php foreach ($skills as $skill): ?>
                            <article class="skill-card glass-panel reveal tilt-card">
                                <div class="skill-head">
                                    <h3><?php echo esc($skill['title']); ?></h3>
                                    <span><?php echo esc((string) $skill['level']); ?>%</span>
                                </div>
                                <p><?php echo esc($skill['description']); ?></p>
                                <div class="skill-meter">
                                    <span style="width: <?php echo esc((string) $skill['level']); ?>%;"></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section
            id="experience"
            class="story-section"
            data-guide-align="right"
            data-guide-eyebrow="Work Mode"
            data-guide-title="What I Build"
            data-guide-description="From backend systems to custom dashboards, the focus stays on useful products, stable logic, and clean execution."
        >
            <div class="container section-shell">
                <div class="section-heading reveal">
                    <span class="section-kicker">Experience / What I Do</span>
                    <h2>Turning requirements into sharp, recruiter-friendly execution.</h2>
                    <p>I work best where systems need clarity, workflows need structure, and product ideas need someone who can implement them thoughtfully across backend and UI layers.</p>
                </div>

                <div class="service-grid">
                    <?php foreach ($services as $service): ?>
                        <article class="service-card glass-panel reveal tilt-card">
                            <h3><?php echo esc($service['title']); ?></h3>
                            <p><?php echo esc($service['copy']); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section
            id="projects"
            class="story-section"
            data-guide-align="center"
            data-guide-eyebrow="Project Bay"
            data-guide-title="Selected Builds"
            data-guide-description="A portfolio-ready sample of systems centered on business logic, control panels, dynamic interfaces, and product usability."
        >
            <div class="container section-shell">
                <div class="section-heading reveal">
                    <span class="section-kicker">Projects Showcase</span>
                    <h2>Concept projects styled like premium product stories.</h2>
                    <p>Each card is powered from editable PHP arrays, so the portfolio is easy to update as real projects evolve.</p>
                </div>

                <div class="project-grid">
                    <?php foreach ($projects as $project): ?>
                        <article class="project-card glass-panel reveal tilt-card">
                            <span class="project-tag"><?php echo esc($project['tag']); ?></span>
                            <h3><?php echo esc($project['title']); ?></h3>
                            <p><?php echo esc($project['description']); ?></p>
                            <div class="project-stack">
                                <?php foreach ($project['stack'] as $stackItem): ?>
                                    <span><?php echo esc($stackItem); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <a class="project-link" href="<?php echo esc($project['href']); ?>">
                                <?php echo esc($project['cta']); ?>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section
            id="strengths"
            class="story-section"
            data-guide-align="left"
            data-guide-eyebrow="Why Simran"
            data-guide-title="Working Style"
            data-guide-description="Reliable logic, fast learning, feature ownership, and practical thinking make the collaboration strong."
        >
            <div class="container section-shell">
                <div class="section-heading reveal">
                    <span class="section-kicker">Strengths / Why Work With Me</span>
                    <h2>I bring backend seriousness without losing design awareness or delivery speed.</h2>
                    <p>This combination helps me contribute beyond isolated code tasks and think in terms of product usefulness, maintainability, and momentum.</p>
                </div>

                <div class="strength-grid">
                    <?php foreach ($strengths as $index => $strength): ?>
                        <article class="strength-card glass-panel reveal tilt-card">
                            <span class="strength-number"><?php echo esc(sprintf('%02d', $index + 1)); ?></span>
                            <p><?php echo esc($strength); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section
            id="contact"
            class="story-section contact-section"
            data-guide-align="center"
            data-guide-eyebrow="Connection Point"
            data-guide-title="Presentation Complete"
            data-guide-description="Ready to talk about backend engineering, product features, dashboards, or a new build that needs both logic and polish."
        >
            <div class="container section-shell">
                <div class="section-heading reveal">
                    <span class="section-kicker">Contact</span>
                    <h2>Let&apos;s build something sharp, useful, and technically solid.</h2>
                    <p>If you&apos;re hiring, collaborating, or planning a product, I&apos;m open to meaningful conversations around engineering, systems, and execution.</p>
                </div>

                <div class="contact-layout">
                    <div class="contact-panel glass-panel reveal">
                        <h3>Direct Channels</h3>
                        <div class="contact-links">
                            <?php foreach ($contactLinks as $contact): ?>
                                <?php $isExternalLink = strpos($contact['href'], 'http') === 0; ?>
                                <a href="<?php echo esc($contact['href']); ?>"<?php echo $isExternalLink ? ' target="_blank" rel="noreferrer"' : ''; ?>>
                                    <span><?php echo esc($contact['label']); ?></span>
                                    <strong><?php echo esc($contact['value']); ?></strong>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-panel glass-panel reveal">
                        <h3>Start a Conversation</h3>

                        <?php if ($formSuccess): ?>
                            <div class="form-alert success"><?php echo esc($formSuccess); ?></div>
                        <?php endif; ?>

                        <form method="post" class="contact-form" novalidate>
                            <label>
                                <span>Name</span>
                                <input type="text" name="name" value="<?php echo esc($formState['name']); ?>" placeholder="Your name">
                                <?php if (isset($formErrors['name'])): ?>
                                    <small class="field-error"><?php echo esc($formErrors['name']); ?></small>
                                <?php endif; ?>
                            </label>

                            <label>
                                <span>Email</span>
                                <input type="email" name="email" value="<?php echo esc($formState['email']); ?>" placeholder="you@example.com">
                                <?php if (isset($formErrors['email'])): ?>
                                    <small class="field-error"><?php echo esc($formErrors['email']); ?></small>
                                <?php endif; ?>
                            </label>

                            <label>
                                <span>Subject</span>
                                <input type="text" name="subject" value="<?php echo esc($formState['subject']); ?>" placeholder="Project, role, or collaboration">
                                <?php if (isset($formErrors['subject'])): ?>
                                    <small class="field-error"><?php echo esc($formErrors['subject']); ?></small>
                                <?php endif; ?>
                            </label>

                            <label>
                                <span>Message</span>
                                <textarea name="message" rows="5" placeholder="Tell me about the project, product, or opportunity."><?php echo esc($formState['message']); ?></textarea>
                                <?php if (isset($formErrors['message'])): ?>
                                    <small class="field-error"><?php echo esc($formErrors['message']); ?></small>
                                <?php endif; ?>
                            </label>

                            <button class="btn btn-primary" type="submit">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p><?php echo esc($site['name']); ?> • <?php echo esc($site['role']); ?> • Built in core PHP</p>
            <a href="#hero">Back to top</a>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
