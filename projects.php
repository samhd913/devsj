<?php
require_once 'config.php';
require_once MODELS_PATH . '/ProjectModel.php';

$pageTitle = "پروژه‌ها";
$projectModel = new ProjectModel();
$projects = $projectModel->getAllProjects();

include 'views/header.php';
?>

<!-- Projects Section -->
<section class="projects-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title neon-text-glow">پروژه‌های من</h2>
            <p class="section-subtitle">نمونه کارهای منتخب و پروژه‌های برجسته</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($projects)): ?>
                <?php foreach ($projects as $project): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="project-card neon-card">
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
                        <p class="text-muted">هنوز پروژه‌ای ثبت نشده است.</p>
                        <a href="index.php" class="btn btn-neon-outline mt-3">
                            <i class="fas fa-arrow-right me-2"></i>بازگشت به صفحه اصلی
                        </a>
                    </div>
                </div>
            <?php endif; ?>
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

