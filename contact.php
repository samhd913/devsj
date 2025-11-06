<?php
require_once 'config.php';

$pageTitle = "تماس با من";
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['contactName'] ?? '';
    $email = $_POST['contactEmail'] ?? '';
    $messageText = $_POST['contactMessage'] ?? '';
    
    // Simple validation
    if (empty($name) || empty($email) || empty($messageText)) {
        $error = 'لطفاً تمام فیلدها را پر کنید';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'ایمیل معتبر نیست';
    } else {
        // Here you can add code to save message to database or send email
        // For now, just show success message
        $message = 'پیام شما با موفقیت ارسال شد! به زودی با شما تماس خواهم گرفت.';
        
        // Clear form
        $_POST = [];
    }
}

include 'views/header.php';
?>

<!-- Contact Section -->
<section class="contact-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title neon-text-glow">تماس با من</h2>
            <p class="section-subtitle">با من در ارتباط باشید</p>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success text-center">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="contact-card neon-card">
                    <form method="POST" action="contact.php" id="contactForm">
                        <div class="mb-3">
                            <label for="contactName" class="form-label">
                                <i class="fas fa-user me-2"></i>نام
                            </label>
                            <input type="text" 
                                   class="form-control neon-input" 
                                   id="contactName" 
                                   name="contactName"
                                   value="<?php echo isset($_POST['contactName']) ? htmlspecialchars($_POST['contactName']) : ''; ?>"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="contactEmail" class="form-label">
                                <i class="fas fa-envelope me-2"></i>ایمیل
                            </label>
                            <input type="email" 
                                   class="form-control neon-input" 
                                   id="contactEmail" 
                                   name="contactEmail"
                                   value="<?php echo isset($_POST['contactEmail']) ? htmlspecialchars($_POST['contactEmail']) : ''; ?>"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label for="contactMessage" class="form-label">
                                <i class="fas fa-comment me-2"></i>پیام
                            </label>
                            <textarea class="form-control neon-input" 
                                      id="contactMessage" 
                                      name="contactMessage"
                                      rows="5" 
                                      required><?php echo isset($_POST['contactMessage']) ? htmlspecialchars($_POST['contactMessage']) : ''; ?></textarea>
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
                    <i class="fas fa-envelope neon-icon"></i>
                    <p class="mt-3">devsj@example.com</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="contact-item">
                    <i class="fab fa-github neon-icon"></i>
                    <p class="mt-3">github.com/devsj</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="contact-item">
                    <i class="fab fa-linkedin neon-icon"></i>
                    <p class="mt-3">linkedin.com/in/devsj</p>
                </div>
            </div>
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

