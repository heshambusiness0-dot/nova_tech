<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

startSession();

if (isLoggedIn()) {
    header('Location: ' . baseUrl());
    exit;
}

$currentPage = 'register';
$pageTitle = 'Create Account';
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name            = trim($_POST['name'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $result = registerUser($name, $email, $password);
        if ($result['success']) {
            header('Location: ' . baseUrl());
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
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h2>Create Account</h2>
                        <p>Join NovaTech and start shopping</p>
                    </div>

                    <?php if ($error): ?>
                    <div class="auth-alert auth-alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><?= sanitize($error) ?></span>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="auth-form" id="registerForm">
                        <div class="form-group">
                            <label for="regName" class="form-label">
                                <i class="bi bi-person"></i> Full Name
                            </label>
                            <input type="text" class="form-control" id="regName" name="name" 
                                   placeholder="John Doe" value="<?= sanitize($_POST['name'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="regEmail" class="form-label">
                                <i class="bi bi-envelope"></i> Email Address
                            </label>
                            <input type="email" class="form-control" id="regEmail" name="email" 
                                   placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="regPassword" class="form-label">
                                <i class="bi bi-lock"></i> Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="regPassword" name="password" 
                                       placeholder="Min. 6 characters" required minlength="6">
                                <button type="button" class="password-toggle" onclick="togglePassword('regPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="regConfirmPassword" class="form-label">
                                <i class="bi bi-lock-fill"></i> Confirm Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="regConfirmPassword" name="confirm_password" 
                                       placeholder="Re-enter your password" required minlength="6">
                                <button type="button" class="password-toggle" onclick="togglePassword('regConfirmPassword', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-nova btn-primary-nova w-100 justify-content-center auth-submit">
                            <i class="bi bi-person-check"></i> Create Account
                        </button>
                    </form>

                    <div class="auth-footer">
                        <p>Already have an account? <a href="<?= baseUrl('login.php') ?>">Sign In</a></p>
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
