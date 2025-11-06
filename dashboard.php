<?php
require_once 'config.php';
require_once VIEWMODELS_PATH . '/AuthViewModel.php';
require_once VIEWMODELS_PATH . '/DashboardViewModel.php';

$pageTitle = "داشبورد";
$authViewModel = new AuthViewModel();
$authViewModel->requireLogin();

$dashboardViewModel = new DashboardViewModel();
$dashboardData = $dashboardViewModel->getDashboardData($_SESSION['user_id']);

include 'views/header.php';
?>

<section class="dashboard-section py-5">
    <div class="container">
        <div class="dashboard-header mb-5">
            <h1 class="dashboard-title neon-text-glow">
                <i class="fas fa-tachometer-alt me-2"></i>
                داشبورد کاربری
            </h1>
            <p class="text-muted">
                خوش آمدید، 
                <span class="neon-accent"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </p>
        </div>
        
        <div class="row g-4">
            <!-- Welcome Card -->
            <div class="col-md-12">
                <div class="dashboard-card neon-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="card-title mb-3">
                                    <i class="fas fa-hand-sparkles neon-accent me-2"></i>
                                    به DevsJ خوش آمدید!
                                </h3>
                                <p class="card-text">
                                    این پنل مدیریتی شماست. از اینجا می‌توانید اطلاعات حساب کاربری، 
                                    پروژه‌ها و فعالیت‌های خود را مدیریت کنید.
                                </p>
                                <a href="index.php" class="btn btn-neon-outline mt-3">
                                    <i class="fas fa-home me-2"></i>بازگشت به صفحه اصلی
                                </a>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="dashboard-icon-large">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="col-md-4">
                <div class="dashboard-card neon-card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-code"></i>
                        </div>
                        <h3 class="stat-number"><?php echo $dashboardData['projects_count']; ?></h3>
                        <p class="stat-label">پروژه‌ها</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="dashboard-card neon-card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h3 class="stat-number">
                            <?php echo date('Y-m-d', strtotime($dashboardData['user']['created_at'])); ?>
                        </h3>
                        <p class="stat-label">تاریخ عضویت</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="dashboard-card neon-card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3 class="stat-number">فعال</h3>
                        <p class="stat-label">وضعیت حساب</p>
                    </div>
                </div>
            </div>
            
            <!-- Chat Room Card -->
            <div class="col-md-12 mt-4">
                <div class="dashboard-card neon-card chat-room-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="card-title mb-3">
                                    <i class="fas fa-comments neon-accent me-2"></i>
                                    چت روم
                                </h3>
                                <p class="card-text">
                                    با سایر کاربران در ارتباط باشید و پیام‌های خود را به اشتراک بگذارید.
                                </p>
                                <a href="chatroom.php" class="btn btn-neon-primary mt-3">
                                    <i class="fas fa-comment-dots me-2"></i>ورود به چت روم
                                </a>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="chat-icon-large">
                                    <i class="fas fa-comments"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Projects -->
            <?php if (!empty($dashboardData['recent_projects'])): ?>
                <div class="col-md-12">
                    <div class="dashboard-card neon-card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                <i class="fas fa-folder-open me-2"></i>
                                پروژه‌های اخیر
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <?php foreach ($dashboardData['recent_projects'] as $project): ?>
                                    <div class="col-md-4">
                                        <div class="project-mini-card">
                                            <h6><?php echo htmlspecialchars($project['title']); ?></h6>
                                            <p class="text-muted small">
                                                <?php echo htmlspecialchars(substr($project['description'], 0, 80)) . '...'; ?>
                                            </p>
                                            <div class="project-links">
                                                <?php if ($project['demo_url']): ?>
                                                    <a href="<?php echo htmlspecialchars($project['demo_url']); ?>" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-neon-primary">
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
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="logout.php" class="btn btn-neon-danger">
                <i class="fas fa-sign-out-alt me-2"></i>خروج از حساب کاربری
            </a>
        </div>
    </div>
</section>

<?php include 'views/footer.php'; ?>

