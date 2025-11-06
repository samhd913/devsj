<?php
require_once 'config.php';
require_once VIEWMODELS_PATH . '/AuthViewModel.php';

$pageTitle = "ثبت‌نام";
$authViewModel = new AuthViewModel();

// Redirect if already logged in
if ($authViewModel->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$csrfToken = $authViewModel->generateCSRFToken();
$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $authViewModel->register(
        $_POST['username'] ?? '',
        $_POST['email'] ?? '',
        $_POST['password'] ?? '',
        $_POST['confirm_password'] ?? '',
        $_POST['csrf_token'] ?? ''
    );
    
    if ($result['success']) {
        $message = $result['message'];
    } else {
        $errors = $result['errors'];
    }
}

include 'views/header.php';
?>

<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="auth-card neon-card">
                    <div class="auth-header text-center mb-4">
                        <i class="fas fa-user-plus neon-icon-large mb-3"></i>
                        <h2 class="auth-title neon-text-glow">ایجاد حساب کاربری</h2>
                        <p class="text-light">به خانواده DevsJ بپیوندید</p>
                    </div>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($message): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="register.php" id="registerForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">
                                <i class="fas fa-user me-2"></i>نام کاربری
                            </label>
                            <input type="text" 
                                   class="form-control neon-input" 
                                   id="username" 
                                   name="username" 
                                   required
                                   autocomplete="username"
                                   minlength="3"
                                   pattern="[a-zA-Z0-9_]+">
                            <small class="form-text text-light" style="opacity: 0.7;">
                                حداقل 3 کاراکتر، فقط حروف، اعداد و زیرخط مجاز است
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>ایمیل
                            </label>
                            <input type="email" 
                                   class="form-control neon-input" 
                                   id="email" 
                                   name="email" 
                                   required
                                   autocomplete="email">
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>رمز عبور
                            </label>
                            <input type="password" 
                                   class="form-control neon-input" 
                                   id="password" 
                                   name="password" 
                                   required
                                   autocomplete="new-password"
                                   minlength="6">
                            <small class="form-text text-light" style="opacity: 0.7;">
                                حداقل 6 کاراکتر
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">
                                <i class="fas fa-lock me-2"></i>تکرار رمز عبور
                            </label>
                            <input type="password" 
                                   class="form-control neon-input" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   required
                                   autocomplete="new-password">
                        </div>
                        
                        <button type="submit" class="btn btn-neon-primary w-100 mb-3">
                            <i class="fas fa-user-plus me-2"></i>ثبت‌نام
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="text-light mb-3">
                            قبلاً ثبت‌نام کرده‌اید؟
                        </p>
                        <a href="login.php" class="btn btn-neon-outline w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>وارد شوید
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
$extraScripts = [SITE_URL . '/assets/js/auth-validation.js'];
include 'views/footer.php'; 
?>

