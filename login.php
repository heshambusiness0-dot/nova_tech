<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

startSession();

if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ' . baseUrl('admin/'));
    } else {
        header('Location: ' . baseUrl());
    }
    exit;
}

$currentPage = 'login';
$pageTitle = 'Sign In';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $result = loginUser($email, $password);
        if ($result['success']) {
            if ($result['role'] === 'admin') {
                header('Location: ' . baseUrl('admin/'));
            } else {
                header('Location: ' . baseUrl());
            }
            exit;
        } else {
            $error = $result['message'];
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card fade-in-up visible">
                    <div class="auth-header">
                        <div class="auth-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h2>Welcome Back</h2>
                        <p>Sign in to your NovaTech account</p>
                    </div>

                    <?php if ($error): ?>
                    <div class="auth-alert auth-alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><?= sanitize($error) ?></span>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="auth-form" id="loginForm">
                        <div class="form-group">
                            <label for="loginEmail" class="form-label">
                                <i class="bi bi-envelope"></i> Email Address
                            </label>
                            <input type="email" class="form-control" id="loginEmail" name="email" 
                                   placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="loginPassword" class="form-label">
                                <i class="bi bi-lock"></i> Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="loginPassword" name="password" 
                                       placeholder="Enter your password" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('loginPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-nova btn-primary-nova w-100 justify-content-center auth-submit">
                            <i class="bi bi-box-arrow-in-right"></i> Sign In
                        </button>
                    </form>

                    <div class="auth-footer">
                        <p>Don't have an account? <a href="<?= baseUrl('register.php') ?>">Create Account</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
