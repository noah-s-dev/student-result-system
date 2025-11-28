<?php
/**
 * Main Login Page
 * Student Result Management System
 */

session_start();
require_once 'config/database.php';
require_once 'includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: student/dashboard.php');
    }
    exit();
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        $result = $auth->login($username, $password);
        
        if ($result['success']) {
            // Redirect based on role
            if ($result['role'] == 'admin') {
                header('Location: admin/dashboard.php');
            } else {
                header('Location: student/dashboard.php');
            }
            exit();
        } else {
            $error = $result['message'];
        }
    }
}

// Handle URL parameters
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'login_required':
            $error = 'Please login to access this page';
            break;
        case 'access_denied':
            $error = 'Access denied. You do not have permission to access this page';
            break;
        case 'session_expired':
            $error = 'Your session has expired. Please login again';
            break;
    }
}

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'logout':
            $success = 'You have been logged out successfully';
            break;
        case 'password_changed':
            $success = 'Password changed successfully. Please login with your new password';
            break;
    }
}

function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Result Management System - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="container-fluid h-100">
        <div class="row h-100">
            <!-- Left side - Login Form -->
            <div class="col-md-6 d-flex align-items-center justify-content-center login-left-section">
                <div class="login-form-container fade-in">
                    <div class="text-center mb-4">
                        <div class="login-icon-wrapper mb-3">
                            <i class="fas fa-graduation-cap fa-3x text-primary"></i>
                        </div>
                        <h2 class="fw-bold text-gradient mb-2">Student Result Management</h2>
                        <p class="text-muted mb-0">Welcome back! Please sign in to continue</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="login-form">
                        <div class="mb-4">
                            <label for="username" class="form-label fw-semibold">
                                <i class="fas fa-user me-2 text-primary"></i>Username
                            </label>
                            <div class="input-wrapper">
                                <input type="text" class="form-control form-control-lg modern-input" id="username" name="username" 
                                       placeholder="Enter your username"
                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                       required autocomplete="username">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">
                                <i class="fas fa-lock me-2 text-primary"></i>Password
                            </label>
                            <div class="input-group modern-input-group">
                                <input type="password" class="form-control form-control-lg modern-input" id="password" name="password" 
                                       placeholder="Enter your password"
                                       required autocomplete="current-password">
                                <button class="btn btn-outline-secondary password-toggle" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check modern-checkbox">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">
                                    <i class="fas fa-check-circle me-1"></i>Remember me for 30 days
                                </label>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn btn-primary btn-lg w-100 modern-btn mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            <span>Sign In Securely</span>
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            Secure access to your academic information
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right side - Welcome Section -->
            <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center login-right-section">
                <div class="text-center text-white welcome-content slide-in">
                    <div class="welcome-icon-wrapper mb-4">
                        <i class="fas fa-graduation-cap fa-4x opacity-90"></i>
                    </div>
                    <h1 class="display-5 fw-bold mb-3">Welcome to SRMS</h1>
                    <p class="lead mb-5 opacity-90">
                        Your gateway to academic excellence. Access comprehensive student records, track performance, and manage results with our modern, secure platform.
                    </p>
                    <div class="row g-4">
                        <div class="col-12 col-lg-4">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-users fa-2x mb-3"></i>
                                </div>
                                <h6 class="fw-semibold">Student Management</h6>
                                <p class="small opacity-75 mb-0">Comprehensive student profiles and records</p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-chart-bar fa-2x mb-3"></i>
                                </div>
                                <h6 class="fw-semibold">Result Analytics</h6>
                                <p class="small opacity-75 mb-0">Advanced performance tracking and insights</p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt fa-2x mb-3"></i>
                                </div>
                                <h6 class="fw-semibold">Secure Platform</h6>
                                <p class="small opacity-75 mb-0">Enterprise-grade security and privacy</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>

