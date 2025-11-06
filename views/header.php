<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>DevsJ</title>
    
    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/assets/css/style.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
    // تشخیص صفحه فعلی برای هایلایت کردن آیتم ناوبری
    $currentPage = basename($_SERVER['PHP_SELF']);
    $isLoggedIn = isset($_SESSION['user_id']);
    
    // تعریف لینک‌های ناوبری
    $navLinks = [
        ['url' => 'index.php', 'label' => 'خانه', 'icon' => 'fas fa-home'],
        ['url' => 'skills.php', 'label' => 'مهارت‌ها', 'icon' => 'fas fa-code'],
        ['url' => 'projects.php', 'label' => 'پروژه‌ها', 'icon' => 'fas fa-briefcase'],
        ['url' => 'contact.php', 'label' => 'تماس', 'icon' => 'fas fa-envelope'],
    ];
    
    if ($isLoggedIn) {
        $navLinks[] = ['url' => 'dashboard.php', 'label' => 'داشبورد', 'icon' => 'fas fa-tachometer-alt'];
        $navLinks[] = ['url' => 'chatroom.php', 'label' => 'چت روم', 'icon' => 'fas fa-comments'];
        $navLinks[] = ['url' => 'logout.php', 'label' => 'خروج', 'icon' => 'fas fa-sign-out-alt'];
    } else {
        $navLinks[] = ['url' => 'login.php', 'label' => 'ورود', 'icon' => 'fas fa-sign-in-alt'];
        $navLinks[] = ['url' => 'register.php', 'label' => 'ثبت‌نام', 'icon' => 'fas fa-user-plus', 'isButton' => true];
    }
    
    // تابع برای بررسی اینکه آیا لینک فعال است
    function isActive($url, $currentPage) {
        if ($url === $currentPage) return true;
        if (strpos($url, '#') !== false) {
            $baseUrl = explode('#', $url)[0];
            return $baseUrl === $currentPage;
        }
        return false;
    }
    ?>
    
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark neon-nav">
        <div class="container">
            <a class="navbar-brand neon-text" href="index.php">
                <i class="fas fa-code me-2"></i>DevsJ
            </a>
            
            <!-- Desktop Navigation -->
            <div class="navbar-nav-desktop d-none d-lg-flex">
                <ul class="navbar-nav ms-auto">
                    <?php foreach ($navLinks as $link): ?>
                        <?php if (isset($link['isButton']) && $link['isButton']): ?>
                            <li class="nav-item">
                                <a class="nav-link btn-neon-primary register-btn" 
                                   href="<?php echo $link['url']; ?>"
                                   data-page="<?php echo basename(explode('#', $link['url'])[0]); ?>">
                                    <i class="<?php echo $link['icon']; ?> me-2"></i><?php echo $link['label']; ?>
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo isActive($link['url'], $currentPage) ? 'active' : ''; ?>" 
                                   href="<?php echo $link['url']; ?>"
                                   data-page="<?php echo basename(explode('#', $link['url'])[0]); ?>">
                                    <i class="<?php echo $link['icon']; ?> me-2"></i><?php echo $link['label']; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="navbar-toggler d-lg-none" type="button" id="sidebarToggle" aria-label="Toggle navigation" data-bs-toggle="" data-bs-target="">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
    
    <!-- Mobile Sidebar -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <div class="sidebar-content">
            <div class="sidebar-header">
                <a class="sidebar-brand neon-text" href="index.php">
                    <i class="fas fa-code me-2"></i>DevsJ
                </a>
                <button class="sidebar-close" id="sidebarClose" aria-label="Close sidebar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="sidebar-nav">
                <ul class="sidebar-menu">
                    <?php foreach ($navLinks as $link): ?>
                        <li class="sidebar-item">
                            <?php if (isset($link['isButton']) && $link['isButton']): ?>
                                <a class="sidebar-link sidebar-button <?php echo isActive($link['url'], $currentPage) ? 'active' : ''; ?>" 
                                   href="<?php echo $link['url']; ?>"
                                   data-page="<?php echo basename(explode('#', $link['url'])[0]); ?>">
                                    <i class="<?php echo $link['icon']; ?>"></i>
                                    <span><?php echo $link['label']; ?></span>
                                </a>
                            <?php else: ?>
                                <a class="sidebar-link <?php echo isActive($link['url'], $currentPage) ? 'active' : ''; ?>" 
                                   href="<?php echo $link['url']; ?>"
                                   data-page="<?php echo basename(explode('#', $link['url'])[0]); ?>">
                                    <i class="<?php echo $link['icon']; ?>"></i>
                                    <span><?php echo $link['label']; ?></span>
                                </a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <?php if ($isLoggedIn): ?>
                <div class="sidebar-footer">
                    <div class="sidebar-user-info">
                        <div class="user-avatar-small">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="user-details">
                            <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            <span class="user-email"><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

