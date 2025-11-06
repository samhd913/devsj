    <footer class="neon-footer text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">
                <i class="fas fa-code me-2"></i>
                <span class="neon-text">DevsJ</span> - ساخته شده با 
                <i class="fas fa-heart text-danger mx-1"></i>
                و تکنولوژی‌های مدرن
            </p>
            <p class="text-muted small mt-2">
                © <?php echo date('Y'); ?> تمامی حقوق محفوظ است
            </p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <?php if (isset($extraScripts)): ?>
        <?php foreach ($extraScripts as $script): ?>
            <script src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

