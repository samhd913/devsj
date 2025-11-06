<?php
/**
 * DevsJ - Authentication ViewModel
 * Handles authentication logic and validation
 */

require_once MODELS_PATH . '/UserModel.php';

class AuthViewModel {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    /**
     * Generate CSRF token
     */
    public function generateCSRFToken() {
        if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }
    
    /**
     * Validate CSRF token
     */
    public function validateCSRFToken($token) {
        return isset($_SESSION[CSRF_TOKEN_NAME]) && 
               hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }
    
    /**
     * Register new user
     */
    public function register($username, $email, $password, $confirmPassword, $csrfToken) {
        $errors = [];
        
        // Validate CSRF token
        if (!$this->validateCSRFToken($csrfToken)) {
            $errors[] = "Invalid security token. Please refresh the page.";
            return ['success' => false, 'errors' => $errors];
        }
        
        // Validate username
        if (empty($username)) {
            $errors[] = "Username is required.";
        } elseif (strlen($username) < 3) {
            $errors[] = "Username must be at least 3 characters.";
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors[] = "Username can only contain letters, numbers, and underscores.";
        } elseif ($this->userModel->usernameExists($username)) {
            $errors[] = "Username already exists.";
        }
        
        // Validate email
        if (empty($email)) {
            $errors[] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        } elseif ($this->userModel->emailExists($email)) {
            $errors[] = "Email already registered.";
        }
        
        // Validate password
        if (empty($password)) {
            $errors[] = "Password is required.";
        } elseif (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        } elseif ($password !== $confirmPassword) {
            $errors[] = "Passwords do not match.";
        }
        
        if (empty($errors)) {
            if ($this->userModel->createUser($username, $email, $password)) {
                return ['success' => true, 'message' => 'Registration successful! Please login.'];
            } else {
                $errors[] = "Registration failed. Please try again.";
            }
        }
        
        return ['success' => false, 'errors' => $errors];
    }
    
    /**
     * Login user
     */
    public function login($email, $password, $csrfToken) {
        $errors = [];
        
        // Validate CSRF token
        if (!$this->validateCSRFToken($csrfToken)) {
            $errors[] = "Invalid security token. Please refresh the page.";
            return ['success' => false, 'errors' => $errors];
        }
        
        // Validate inputs
        if (empty($email)) {
            $errors[] = "Email is required.";
        }
        
        if (empty($password)) {
            $errors[] = "Password is required.";
        }
        
        if (empty($errors)) {
            $user = $this->userModel->findUserByEmail($email);
            
            if ($user && $this->userModel->verifyPassword($password, $user['password_hash'])) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                
                // Update last login
                $this->userModel->updateLastLogin($user['id']);
                
                return ['success' => true, 'redirect' => 'dashboard.php'];
            } else {
                $errors[] = "Invalid email or password.";
            }
        }
        
        return ['success' => false, 'errors' => $errors];
    }
    
    /**
     * Logout user
     */
    public function logout() {
        $_SESSION = array();
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        session_destroy();
        return true;
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Get current user data
     */
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'email' => $_SESSION['email']
            ];
        }
        return null;
    }
    
    /**
     * Require login (redirect if not logged in)
     */
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }
}
?>

