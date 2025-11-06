<?php
require_once 'config.php';

$pageTitle = "مهارت‌ها";

// Sample skills data (can be moved to database later)
$skills = [
    ['name' => 'PHP', 'level' => 90, 'icon' => 'fab fa-php', 'description' => 'توسعه وب با PHP و فریم‌ورک‌های آن'],
    ['name' => 'MySQL', 'level' => 85, 'icon' => 'fas fa-database', 'description' => 'طراحی و مدیریت پایگاه داده'],
    ['name' => 'JavaScript', 'level' => 88, 'icon' => 'fab fa-js', 'description' => 'توسعه فرانت‌اند و تعامل با کاربر'],
    ['name' => 'Bootstrap', 'level' => 95, 'icon' => 'fab fa-bootstrap', 'description' => 'طراحی ریسپانسیو و مدرن'],
    ['name' => 'HTML/CSS', 'level' => 92, 'icon' => 'fab fa-html5', 'description' => 'ساختار و استایل صفحات وب'],
    ['name' => 'Git', 'level' => 80, 'icon' => 'fab fa-git-alt', 'description' => 'مدیریت نسخه و همکاری تیمی'],
];

include 'views/header.php';
?>

<!-- Skills Section -->
<section class="skills-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title neon-text-glow">مهارت‌های من</h2>
            <p class="section-subtitle">تکنولوژی‌ها و ابزارهایی که با آنها کار می‌کنم</p>
        </div>
        <div class="row g-4">
            <?php foreach ($skills as $skill): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="skill-card neon-card">
                        <div class="skill-icon mb-3">
                            <i class="<?php echo $skill['icon']; ?>"></i>
                        </div>
                        <h5 class="skill-name"><?php echo htmlspecialchars($skill['name']); ?></h5>
                        <?php if (isset($skill['description'])): ?>
                            <p class="text-muted small mb-3"><?php echo htmlspecialchars($skill['description']); ?></p>
                        <?php endif; ?>
                        <div class="skill-progress">
                            <div class="progress neon-progress">
                                <div class="progress-bar neon-progress-bar" 
                                     role="progressbar" 
                                     style="width: <?php echo $skill['level']; ?>%"
                                     data-width="<?php echo $skill['level']; ?>">
                                </div>
                            </div>
                            <span class="skill-level"><?php echo $skill['level']; ?>%</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="index.php" class="btn btn-neon-outline">
                    <i class="fas fa-arrow-right me-2"></i>بازگشت به صفحه اصلی
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'views/footer.php'; ?>

