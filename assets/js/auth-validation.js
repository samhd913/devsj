/**
 * DevsJ - Authentication Form Validation
 * Client-side validation for login and register forms
 */

document.addEventListener('DOMContentLoaded', function() {
    // Register form validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            if (!validateRegisterForm()) {
                e.preventDefault();
            }
        });

        // Real-time password match validation
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        
        if (password && confirmPassword) {
            confirmPassword.addEventListener('input', function() {
                validatePasswordMatch();
            });
        }

        // Username validation
        const username = document.getElementById('username');
        if (username) {
            username.addEventListener('input', function() {
                validateUsername();
            });
        }
    }

    // Login form validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            if (!validateLoginForm()) {
                e.preventDefault();
            }
        });
    }
});

/**
 * Validate register form
 */
function validateRegisterForm() {
    const username = document.getElementById('username');
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');

    let isValid = true;
    const errors = [];

    // Username validation
    if (!username.value.trim()) {
        showFieldError(username, 'نام کاربری الزامی است');
        isValid = false;
    } else if (username.value.length < 3) {
        showFieldError(username, 'نام کاربری باید حداقل 3 کاراکتر باشد');
        isValid = false;
    } else if (!/^[a-zA-Z0-9_]+$/.test(username.value)) {
        showFieldError(username, 'نام کاربری فقط می‌تواند شامل حروف، اعداد و زیرخط باشد');
        isValid = false;
    } else {
        clearFieldError(username);
    }

    // Email validation
    if (!email.value.trim()) {
        showFieldError(email, 'ایمیل الزامی است');
        isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        showFieldError(email, 'ایمیل معتبر نیست');
        isValid = false;
    } else {
        clearFieldError(email);
    }

    // Password validation
    if (!password.value) {
        showFieldError(password, 'رمز عبور الزامی است');
        isValid = false;
    } else if (password.value.length < 6) {
        showFieldError(password, 'رمز عبور باید حداقل 6 کاراکتر باشد');
        isValid = false;
    } else {
        clearFieldError(password);
    }

    // Confirm password validation
    if (!confirmPassword.value) {
        showFieldError(confirmPassword, 'تکرار رمز عبور الزامی است');
        isValid = false;
    } else if (password.value !== confirmPassword.value) {
        showFieldError(confirmPassword, 'رمزهای عبور مطابقت ندارند');
        isValid = false;
    } else {
        clearFieldError(confirmPassword);
    }

    return isValid;
}

/**
 * Validate login form
 */
function validateLoginForm() {
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    let isValid = true;

    // Email validation
    if (!email.value.trim()) {
        showFieldError(email, 'ایمیل الزامی است');
        isValid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
        showFieldError(email, 'ایمیل معتبر نیست');
        isValid = false;
    } else {
        clearFieldError(email);
    }

    // Password validation
    if (!password.value) {
        showFieldError(password, 'رمز عبور الزامی است');
        isValid = false;
    } else {
        clearFieldError(password);
    }

    return isValid;
}

/**
 * Validate password match in real-time
 */
function validatePasswordMatch() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');

    if (confirmPassword.value && password.value !== confirmPassword.value) {
        showFieldError(confirmPassword, 'رمزهای عبور مطابقت ندارند');
    } else if (confirmPassword.value) {
        clearFieldError(confirmPassword);
    }
}

/**
 * Validate username in real-time
 */
function validateUsername() {
    const username = document.getElementById('username');
    const value = username.value;

    if (value.length > 0 && value.length < 3) {
        showFieldError(username, 'نام کاربری باید حداقل 3 کاراکتر باشد');
    } else if (value.length > 0 && !/^[a-zA-Z0-9_]+$/.test(value)) {
        showFieldError(username, 'نام کاربری فقط می‌تواند شامل حروف، اعداد و زیرخط باشد');
    } else {
        clearFieldError(username);
    }
}

/**
 * Show field error
 */
function showFieldError(field, message) {
    clearFieldError(field);
    
    field.classList.add('is-invalid');
    field.style.borderColor = '#ff6b7a';
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'invalid-feedback d-block';
    errorDiv.textContent = message;
    errorDiv.style.color = '#ff6b7a';
    errorDiv.style.fontSize = '0.875rem';
    errorDiv.style.marginTop = '0.25rem';
    
    field.parentNode.appendChild(errorDiv);
}

/**
 * Clear field error
 */
function clearFieldError(field) {
    field.classList.remove('is-invalid');
    field.style.borderColor = '';
    
    const errorDiv = field.parentNode.querySelector('.invalid-feedback');
    if (errorDiv) {
        errorDiv.remove();
    }
}

