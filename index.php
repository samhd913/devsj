<?php
require_once 'config.php';
require_once MODELS_PATH . '/ProjectModel.php';

$pageTitle = "صفحه اصلی";
$projectModel = new ProjectModel();
try {
    $projects = $projectModel->getAllProjects();
    // Limit to 3 featured projects for homepage, or take first 3 if no featured
    if (empty($projects)) {
        // Try to get all projects if featured query returns empty
        $allProjects = $projectModel->getAllProjects();
        $featuredProjects = array_slice($allProjects, 0, 3);
    } else {
        $featuredProjects = array_slice($projects, 0, 3);
    }
} catch (Exception $e) {
    $featuredProjects = [];
}

include 'views/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <canvas id="particleCanvas" class="particle-canvas"></canvas>
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge mb-3">
                        <span class="badge-text">Full Stack Developer</span>
                    </div>
                    <h1 class="hero-title neon-text-glow">
                        سلام، من <span class="neon-accent typing-text">DevsJ</span> هستم
                    </h1>
                    <p class="hero-subtitle">
                        یک <strong class="neon-text">Full Stack Developer</strong> متخصص در توسعه وب مدرن، 
                        طراحی رابط کاربری زیبا و تجربه کاربری حرفه‌ای. با بیش از 5 سال تجربه در 
                        ساخت اپلیکیشن‌های وب پیشرفته و سیستم‌های مقیاس‌پذیر.
                    </p>
                    <p class="hero-description">
                        من در ساخت وب‌سایت‌های مدرن، اپلیکیشن‌های Single Page Application و 
                        API های RESTful تخصص دارم. هدف من ایجاد تجربه‌های دیجیتالی زیبا و کاربردی است.
                    </p>
                    <div class="hero-buttons mt-4">
                        <a href="#contact" class="btn btn-neon-primary me-3">
                            <i class="fas fa-envelope me-2"></i>تماس با من
                        </a>
                        <a href="#projects" class="btn btn-neon-outline me-3">
                            <i class="fas fa-code me-2"></i>مشاهده پروژه‌ها
                        </a>
                        <a href="skills.php" class="btn btn-neon-outline">
                            <i class="fas fa-user-cog me-2"></i>مهارت‌های من
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <div class="neon-circle pulse-animation">
                        <i class="fas fa-code neon-icon-large"></i>
                    </div>
                    <div class="floating-elements">
                        <div class="float-element float-1"><i class="fab fa-html5"></i></div>
                        <div class="float-element float-2"><i class="fab fa-css3-alt"></i></div>
                        <div class="float-element float-3"><i class="fab fa-js"></i></div>
                        <div class="float-element float-4"><i class="fab fa-php"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="stat-item neon-card">
                    <div class="stat-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 class="stat-number" data-target="50">0</h3>
                    <p class="stat-label">پروژه‌های انجام شده</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item neon-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="stat-number" data-target="30">0</h3>
                    <p class="stat-label">مشتریان راضی</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item neon-card">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="stat-number" data-target="5">0</h3>
                    <p class="stat-label">سال تجربه</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item neon-card">
                    <div class="stat-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3 class="stat-number" data-target="15">0</h3>
                    <p class="stat-label">جایزه و افتخارات</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title neon-text-glow">درباره من</h2>
            <p class="section-subtitle">معرفی کوتاه و تخصص‌های من</p>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-content neon-card">
                    <h3 class="mb-4 neon-text">
                        <i class="fas fa-user-circle me-2"></i>
                        معرفی
                    </h3>
                    <p class="text-light">
                        من یک توسعه‌دهنده Full Stack با علاقه شدید به تکنولوژی‌های مدرن وب هستم. 
                        تجربه من شامل کار با PHP، JavaScript، React، Vue.js و Node.js است.
                    </p>
                    <p class="text-light mt-3">
                        در زمینه‌های طراحی UI/UX، بهینه‌سازی عملکرد، معماری نرم‌افزار و 
                        DevOps نیز فعالیت دارم. همیشه به دنبال یادگیری تکنولوژی‌های جدید 
                        و بهبود مهارت‌هایم هستم.
                    </p>
                    <div class="about-features mt-4">
                        <div class="feature-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>توسعه Frontend و Backend</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>طراحی رابط کاربری مدرن</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>بهینه‌سازی و SEO</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>تست و Debugging</span>
                        </div>
                    </div>
                    <a href="skills.php" class="btn btn-neon-outline mt-4">
                        <i class="fas fa-arrow-left me-2"></i>مشاهده مهارت‌های کامل
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-image">
                    <div class="code-animation-container">
                        <div class="code-window">
                            <div class="code-header">
                                <span class="code-dot"></span>
                                <span class="code-dot"></span>
                                <span class="code-dot"></span>
                                <span class="code-title">devsj.js</span>
                            </div>
                            <div class="code-content">
                                <pre><code><span class="code-keyword">const</span> <span class="code-variable">devsj</span> = {
  <span class="code-property">name</span>: <span class="code-string">'DevsJ'</span>,
  <span class="code-property">role</span>: <span class="code-string">'Full Stack Developer'</span>,
  <span class="code-property">skills</span>: [
    <span class="code-string">'PHP'</span>,
    <span class="code-string">'JavaScript'</span>,
    <span class="code-string">'React'</span>,
    <span class="code-string">'Node.js'</span>
  ],
  <span class="code-property">passion</span>: <span class="code-string">'Creating amazing web experiences'</span>
};</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section id="projects" class="projects-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title neon-text-glow">پروژه‌های برجسته</h2>
            <p class="section-subtitle">نمونه کارهای منتخب و پروژه‌های موفق</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php if (!empty($featuredProjects)): ?>
                <?php foreach ($featuredProjects as $project): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="project-card neon-card project-card-featured">
                            <?php if ($project['image_url']): ?>
                                <div class="project-image">
                                    <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($project['title']); ?>"
                                         class="img-fluid">
                                    <div class="project-overlay">
                                        <?php if ($project['demo_url']): ?>
                                            <a href="<?php echo htmlspecialchars($project['demo_url']); ?>" 
                                               target="_blank" 
                                               class="btn btn-sm btn-neon-primary me-2">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($project['github_url']): ?>
                                            <a href="<?php echo htmlspecialchars($project['github_url']); ?>" 
                                               target="_blank" 
                                               class="btn btn-sm btn-neon-outline">
                                                <i class="fab fa-github"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="project-content">
                                <h5 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h5>
                                <p class="project-description">
                                    <?php echo htmlspecialchars($project['description']); ?>
                                </p>
                                <?php if ($project['technologies']): ?>
                                    <div class="project-tech">
                                        <?php 
                                        $techs = explode(',', $project['technologies']);
                                        foreach ($techs as $tech): 
                                        ?>
                                            <span class="tech-tag"><?php echo trim($tech); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="neon-card text-center py-5">
                        <i class="fas fa-folder-open neon-icon-large mb-3" style="font-size: 4rem; color: rgba(108, 99, 255, 0.3);"></i>
                        <p class="text-light">هنوز پروژه‌ای ثبت نشده است.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <a href="projects.php" class="btn btn-neon-primary">
                <i class="fas fa-arrow-left me-2"></i>مشاهده همه پروژه‌ها
            </a>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title neon-text-glow">تماس با من</h2>
            <p class="section-subtitle">با من در ارتباط باشید و پروژه‌های خود را شروع کنید</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="contact-card neon-card">
                    <form id="contactForm" method="POST" action="contact.php">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="contactName" class="form-label">
                                    <i class="fas fa-user me-2"></i>نام شما
                                </label>
                                <input type="text" 
                                       class="form-control neon-input" 
                                       id="contactName" 
                                       name="contactName"
                                       required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="contactEmail" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>ایمیل شما
                                </label>
                                <input type="email" 
                                       class="form-control neon-input" 
                                       id="contactEmail" 
                                       name="contactEmail"
                                       required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="contactMessage" class="form-label">
                                <i class="fas fa-comment me-2"></i>پیام شما
                            </label>
                            <textarea class="form-control neon-input" 
                                      id="contactMessage" 
                                      name="contactMessage"
                                      rows="6" 
                                      required
                                      placeholder="پیام خود را اینجا بنویسید..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-neon-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>ارسال پیام
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-md-4 text-center">
                <div class="contact-item">
                    <div class="contact-icon-wrapper">
                        <i class="fas fa-envelope neon-icon"></i>
                    </div>
                    <h5 class="mt-3 mb-2 neon-text">ایمیل</h5>
                    <p class="text-light">devsj@example.com</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="contact-item">
                    <div class="contact-icon-wrapper">
                        <i class="fab fa-github neon-icon"></i>
                    </div>
                    <h5 class="mt-3 mb-2 neon-text">GitHub</h5>
                    <p class="text-light">github.com/devsj</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="contact-item">
                    <div class="contact-icon-wrapper">
                        <i class="fab fa-linkedin neon-icon"></i>
                    </div>
                    <h5 class="mt-3 mb-2 neon-text">LinkedIn</h5>
                    <p class="text-light">linkedin.com/in/devsj</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="<?php echo SITE_URL; ?>/assets/js/homepage-animations.js"></script>
<?php include 'views/footer.php'; ?>

