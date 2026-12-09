<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$contact_success = false;
$contact_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $contact_error = 'Your form session expired. Refresh the page and try again.';
    } elseif (!empty($_POST['website'] ?? '')) {
        $contact_success = true;
    } else {
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $subject = trim((string)($_POST['subject'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));
        if ($name === '' || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            mb_strlen($email) > 150 || $subject === '' || mb_strlen($subject) > 180 ||
            $message === '' || mb_strlen($message) > 5000) {
            $contact_error = 'Please complete every field with valid information.';
        } else {
            try {
                $stmt = db()->prepare('INSERT INTO contact_messages (name,email,subject,message) VALUES (?,?,?,?)');
                $stmt->execute([$name, $email, $subject, $message]);
                $contact_success = true;
            } catch (Throwable $ex) {
                error_log($ex->getMessage());
                $contact_error = 'The message could not be sent right now. Please try again later.';
            }
        }
    }
}
$projects = db()->query('SELECT * FROM projects WHERE is_published = 1 ORDER BY sort_order ASC, id DESC')->fetchAll();
$settings = [];
foreach (db()->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll() as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#090d18">
    <meta name="description"
        content="Habtemaryam Abebaw — Information Technology student and aspiring software developer exploring web development, mobile applications, databases and creative digital media.">

    <meta property="og:title" content="Habtemaryam Abebaw | IT Portfolio">
    <meta property="og:description"
        content="Explore my software development projects, technical skills and creative work.">
    <meta property="og:type" content="website">

    <title>Habtemaryam Abebaw | Software Developer Portfolio</title>

    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="glow glow-a"></div>
    <div class="glow glow-b"></div>

    <!-- NAVIGATION -->
    <header class="header">
        <nav class="nav wrap">
            <a class="logo" href="#home" aria-label="Habtemaryam home">
                <span>H</span> Habtemaryam<b>.</b>
            </a>

            <button class="menu" id="menu" aria-label="Open navigation menu" aria-expanded="false"
                aria-controls="navlinks">
                ☰
            </button>

            <div class="navlinks" id="navlinks">
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#services">Services</a>
                <a href="#projects">Projects</a>
                <a href="#journey">Journey</a>
                <a class="nav-cta" href="#contact">Let's talk ↗</a>
            </div>
        </nav>
    </header>

    <main>
        <!-- HERO -->
        <section class="hero wrap" id="home">
            <div class="hero-text">
                <p class="eyebrow"><i></i> INFORMATION TECHNOLOGY STUDENT</p>
                <p class="intro">HELLO, I'M</p>

                <h1>
                    Habtemaryam
                    <br>
                    <span class="gradient">Abebaw.</span>
                </h1>

                <h2>
                    Aspiring
                    <span>Software Developer</span>
                    <em>|</em>
                </h2>

                <p class="lead">
                    I am an Information Technology student passionate about
                    building practical software, mobile applications and web
                    experiences. I enjoy learning how technology works and
                    applying that knowledge to real-world challenges. My work
                    combines programming, database development and creative
                    digital media, with a focus on continuous learning and
                    meaningful projects.
                </p>

                <div class="actions">
                    <a class="btn primary" href="#projects">Explore My Projects ↗</a>
                    <a class="btn secondary" href="#contact">Contact Me</a>
                </div>

                <div class="meta">
                    <span>⌖ &nbsp;Bahir Dar, Ethiopia</span>
                    <span>Information Technology</span>
                </div>
            </div>

            <div class="hero-art">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>

                <div class="portrait">
                    <div class="portrait-top">
                        <span>PROFILE / 001</span>
                        <span>● PORTFOLIO</span>
                    </div>

                    <img src="assets/profile-photo.jpg" alt="Portrait of Habtemaryam Abebaw"
                        onerror="this.onerror=null;this.src='assets/profile-placeholder.svg';">

                    <div class="portrait-caption">
                        <b>Curiosity. Creativity. Technology.</b>
                        <span>Learning, building and improving.</span>
                    </div>
                </div>

                <div class="float-card card-code">
                    <b>&lt;/&gt; Development</b>
                    <small>Web · Mobile · Software</small>
                </div>

                <div class="float-card card-creative">
                    <b>✳ Creative Media</b>
                    <small>Design · Video · Animation</small>
                </div>
            </div>

            <a class="scroll" href="#about">— &nbsp; SCROLL TO DISCOVER</a>
        </section>

        <!-- ABOUT -->
        <section class="section wrap" id="about">
            <div class="section-head">
                <p class="eyebrow">01 / ABOUT ME</p>
                <h2>Building Digital Solutions Through Technology & Creativity

                    <br><span class="gradient">Focused on
                        creating.</span>
                </h2>
            </div>

            <div class="about-grid">
                <div>
                    <p class="big-copy">
                        I am Habtemaryam Abebaw, a third-year Information Technology student at Bahir Dar University,
                        passionate about developing modern digital solutions through programming, technology, and
                        creative design.

                    </p>

                    <p class="muted">
                        My interests include web development, mobile application development, software engineering,
                        database
                        management, graphic design, and video editing.

                    </p>

                    <p class="muted">
                        I enjoy transforming ideas into practical projects, exploring emerging technologies, and solving
                        real-world problems through innovative digital solutions.

                    </p>
                    <p class="muted">
                        My goal is to continuously improve my technical and creative abilities while building useful,
                        user-friendly, and impactful digital products.
                    </p>

                    <a class="text-link" href="#contact">Connect with me ↗</a>
                </div>

                <div class="facts">
                    <article>

                        <div>
                            <h3>

                                Technical Excellence

                            </h3>
                            <p>I focus on developing strong technical capabilities by building practical applications,
                                exploring modern technologies, and applying industry-relevant development practices.</p>
                        </div>
                    </article>

                    <article>

                        <div>
                            <h3> Innovation & Problem Solving
                            </h3>
                            <p>I approach challenges with analytical thinking and creativity, transforming complex
                                problems into efficient, reliable, and user-centered digital solutions.
                            </p>
                        </div>
                    </article>

                    <article>

                        <div>
                            <h3>Continuous Growth & Development</h3>
                            <p>I am committed to lifelong learning, mastering emerging technologies, refining my
                                technical expertise, and consistently delivering higher-quality projects.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- SKILLS -->
        <section class="section shaded" id="skills">
            <div class="wrap">
                <div class="section-head">
                    <p class="eyebrow">02 / TECHNICAL TOOLKIT</p>
                    <h2>Technologies and skills <span class="gradient">I work with.</span></h2>
                    <p class="muted">
                        My current learning areas across programming,
                        application development, databases and creative media.
                    </p>
                </div>

                <div class="skill-grid">
                    <article class="panel">
                        <div class="panel-title">
                            <span>⌘</span>
                            <div>
                                <h3>Programming & Web</h3>
                                <small>Languages and web foundations</small>
                            </div>
                        </div>
                        <div class="tags">
                            <span>HTML5</span><span>CSS3</span>
                            <span>JavaScript</span><span>PHP</span>
                            <span>C++</span><span>Java</span>
                            <span>TypeScript</span>
                        </div>
                    </article>

                    <article class="panel">
                        <div class="panel-title">
                            <span>▣</span>
                            <div>
                                <h3>Mobile Development</h3>
                                <small>Application technologies</small>
                            </div>
                        </div>
                        <div class="tags">
                            <span>Flutter</span><span>Dart</span>
                            <span>React Native</span><span>Expo</span>
                        </div>
                    </article>

                    <article class="panel">
                        <div class="panel-title">
                            <span>▤</span>
                            <div>
                                <h3>Databases & Backend</h3>
                                <small>Data and application services</small>
                            </div>
                        </div>
                        <div class="tags">
                            <span>MySQL</span><span>SQLite</span>
                            <span>Firebase</span><span>Supabase</span>
                            <span>PHP</span>
                        </div>
                    </article>

                    <article class="panel">
                        <div class="panel-title">
                            <span>✳</span>
                            <div>
                                <h3>Creative Media</h3>
                                <small>Visual and digital content</small>
                            </div>
                        </div>
                        <div class="tags">
                            <span>Graphic Design</span>
                            <span>Video Editing</span>
                            <span>Animation</span>
                            <span>Digital Content</span>
                        </div>
                    </article>

                    <article class="panel">
                        <div class="panel-title">
                            <span>◎</span>
                            <div>
                                <h3>Professional Skills</h3>
                                <small>Approach to learning and work</small>
                            </div>
                        </div>
                        <div class="tags">
                            <span>Problem Solving</span>
                            <span>Research</span>
                            <span>Self Learning</span>
                            <span>Collaboration</span>
                            <span>Adaptability</span>
                        </div>
                    </article>
                </div>

                <p class="note">
                    These are current learning and working areas. My experience
                    continues to grow through coursework and practical projects.
                </p>
            </div>
        </section>

        <!-- SERVICES -->
        <section class="section wrap" id="services">
            <div class="section-head">
                <p class="eyebrow">03 / WHAT I DO</p>
                <h2>Ideas into <span class="gradient">digital solutions.</span></h2>
                <p class="muted">
                    Areas of technology and creative work I explore through
                    study, experimentation and hands-on projects.
                </p>
            </div>

            <div class="service-grid">
                <a class="service-card" href="#projects">
                    <div class="service-image">
                        <img src="assets/web-development.jpg" alt="Computer displaying web development code"
                            loading="lazy">
                        <span class="service-number">01</span>
                    </div>
                    <div class="service-content">
                        <h3>Web Development</h3>
                        <p>Building responsive websites and exploring front-end and back-end development with modern web
                            technologies.</p>
                        <span class="service-link">Explore projects ↗</span>
                    </div>
                </a>

                <a class="service-card" href="#projects">
                    <div class="service-image">
                        <img src="assets/mobile-applications.jpg" alt="Smartphone displaying a mobile application"
                            loading="lazy">
                        <span class="service-number">02</span>
                    </div>
                    <div class="service-content">
                        <h3>Mobile Applications</h3>
                        <p>Developing mobile application experiences and learning cross-platform tools such as Flutter
                            and React Native.</p>
                        <span class="service-link">Explore projects ↗</span>
                    </div>
                </a>

                <a class="service-card" href="#projects">
                    <div class="service-image">
                        <img src="assets/software-development.jpg" alt="Software developer working at a computer"
                            loading="lazy">
                        <span class="service-number">03</span>
                    </div>
                    <div class="service-content">
                        <h3>Software Development</h3>
                        <p>Designing and developing software concepts that organize information and address practical
                            everyday needs.</p>
                        <span class="service-link">Explore projects ↗</span>
                    </div>
                </a>

                <a class="service-card" href="#skills">
                    <div class="service-image">
                        <img src="assets/database-development.jpg" alt="Database management interface on a computer"
                            loading="lazy">
                        <span class="service-number">04</span>
                    </div>
                    <div class="service-content">
                        <h3>Database Development</h3>
                        <p>Learning database design, MySQL, data organization and reliable information management.</p>
                        <span class="service-link">View technical skills ↗</span>
                    </div>
                </a>

                <a class="service-card" href="#skills">
                    <div class="service-image">
                        <img src="assets/graphic-design.jpg"
                            alt="Graphic designer creating digital artwork on a computer" loading="lazy">
                        <span class="service-number">05</span>
                    </div>
                    <div class="service-content">
                        <h3>Graphic Design</h3>
                        <p>Creating visual materials, posters, banners and digital graphics with attention to layout and
                            presentation.</p>
                        <span class="service-link">View creative skills ↗</span>
                    </div>
                </a>

                <a class="service-card" href="#skills">
                    <div class="service-image">
                        <img src="assets/video-animation.jpg"
                            alt="Video editor working with a video timeline on a computer" loading="lazy">
                        <span class="service-number">06</span>
                    </div>
                    <div class="service-content">
                        <h3>Video & Animation</h3>
                        <p>Exploring video editing, motion graphics and animation to create engaging digital content.
                        </p>
                        <span class="service-link">View creative skills ↗</span>
                    </div>
                </a>
            </div>
        </section>

        <!-- PROJECTS -->
        <section class="section shaded" id="projects">
            <div class="wrap">
                <div class="section-head">
                    <p class="eyebrow">04 / SELECTED WORK</p>
                    <h2>Projects and <span class="gradient">ideas in progress.</span></h2>
                    <p class="muted">
                        A selection of software projects and concepts I am
                        developing to practise technology and explore
                        practical problem-solving.
                    </p>
                </div>

                <div class="project-grid">
                    <?php foreach ($projects as $project): ?>
                    <article class="project">
                        <div class="project-art <?= e($project['visual_class']) ?>">
                            <small><?= e(strtoupper($project['category'])) ?></small>
                            <div class="project-showcase">
                                <div class="showcase-icon">✦</div>
                                <h3><?= e($project['title']) ?></h3>
                                <p><?= e(strtoupper($project['category'])) ?></p>
                                <div class="showcase-stats">
                                    <?php foreach (array_slice(array_map('trim', explode(',', $project['tech_stack'])), 0, 3) as $tag): ?>
                                        <?php if ($tag !== ''): ?><span><?= e($tag) ?></span><?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="project-copy">
                            <small><?= e(strtoupper($project['category'])) ?></small>
                            <h3><?= e($project['title']) ?></h3>
                            <p><?= e($project['description']) ?></p>
                            <div class="project-tech">
                                <?php foreach (array_filter(array_map('trim', explode(',', $project['tech_stack']))) as $tag): ?>
                                    <span><?= e($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <p class="project-state"><?= e($project['status']) ?></p>
                            <?php if (!empty($project['project_url'])): ?>
                                <a class="project-link" href="<?= e($project['project_url']) ?>" target="_blank" rel="noopener noreferrer">View Project ↗</a>
                            <?php endif; ?>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>

                <p class="warning">
                    Project descriptions reflect their current development
                    stages. Links will be updated when repositories or
                    live demonstrations are available.
                </p>
            </div>
        </section>

        <!-- JOURNEY -->
        <section class="section wrap journey" id="journey">
            <div>
                <p class="eyebrow">05 / EDUCATION & DEVELOPMENT</p>
                <h2>From Academic Foundations to Digital Innovation.

                    <br><span class="gradient">Building for tomorrow.</span>
                </h2>
                <p class="muted">
                    I am an aspiring Software Developer and Technology Enthusiast pursuing a Bachelor's degree in
                    Information Technology at Bahir Dar University.

                    My journey combines academic knowledge, hands-on software development, and creative problem-solving.
                    I continuously explore modern technologies and apply my skills to building practical digital
                    solutions.


                </p>
            </div>

            <div class="timeline">
                <article>
                    <small>ACADEMIC FOUNDATION
                    </small>
                    <h3>Bachelor's Degree in Information Technology
                    </h3>
                    <p>Bahir Dar University | Third-Year Student

                        Building a strong foundation in programming, software engineering, database management, computer
                        systems, and modern information technologies.
                    </p>
                </article>

                <article>
                    <small>PRACTICAL DEVELOPMENT EXPERIENCE
                    </small>
                    <h3>Practical Software Development</h3>
                    <p>Software & Application Development

                        Applying academic knowledge to practical projects, including web applications, mobile solutions,
                        database-driven systems, and interactive digital platforms.
                    </p>
                </article>

                <article>
                    <small>PROFESSIONAL GROWTH & INNOVATION</small>
                    <h3>
                        Technical Excellence & Creative Development</h3>
                    <p>Expanding my expertise through continuous learning, independent projects, emerging technologies,
                        graphic design, and multimedia production.</p>
                </article>
            </div>
        </section>

        <!-- CONTACT -->
        <section class="contact" id="contact">
            <div class="wrap contact-inner">
                <p class="eyebrow">LET'S CONNECT</p>
                <h2>Have a project or an idea?<br><span class="gradient">Let's talk.</span></h2>
                <p>
                    I welcome opportunities to learn, collaborate and
                    exchange ideas about software development and technology.
                </p>
                <?php if ($contact_success): ?>
                    <p class="form-success" role="status">Thank you. Your message has been sent successfully.</p>
                <?php elseif ($contact_error): ?>
                    <p class="form-error" role="alert"><?= e($contact_error) ?></p>
                <?php endif; ?>
                <form class="contact-form" method="post" action="#contact">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="hp-field" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div class="contact-form-row">
                        <label>Your name<input type="text" name="name" maxlength="100" required></label>
                        <label>Email address<input type="email" name="email" maxlength="150" required></label>
                    </div>
                    <label>Subject<input type="text" name="subject" maxlength="180" required></label>
                    <label>Message<textarea name="message" rows="5" maxlength="5000" required></textarea></label>
                    <button class="btn primary" type="submit" name="contact_submit" value="1">Send Message ↗</button>
                </form>

                <div class="contact-foot">
                    <span>BAHIR DAR, ETHIOPIA</span>
                    <span>OPEN TO LEARNING & COLLABORATION</span>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="wrap footer-inner">
            <a class="logo" href="#home"><span>H</span> Habtemaryam<b>.</b></a>
            <p>Built with curiosity, creativity and a passion for technology.</p>

            <div class="social">
                <a href="<?= e($settings['github_url'] ?? '#') ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
                <a href="<?= e($settings['linkedin_url'] ?? '#') ?>" target="_blank"
                    rel="noopener noreferrer">LinkedIn ↗</a>
                <a href="#home">Back to top ↑</a>
            </div>

            <small>© <span id="year"></span> Habtemaryam Abebaw</small>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>