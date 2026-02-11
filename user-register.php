<?php
// user-register.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/auth.php';

$error = '';
$success = '';

// Check if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: user-dashboard.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $auth = new Auth();
        
        // Check if user already exists
        if ($auth->userExists($username, $email)) {
            $error = "Username or email already exists!";
        } else {
            // Register user
            $result = $auth->register($fullname, $email, $username, $password);
            
            if ($result == 'success') {
                // Auto login after registration
                $login_result = $auth->loginUser($username, $password);
                if ($login_result == 'success') {
                    header("Location: user-dashboard.php");
                    exit();
                } else {
                    $success = "Registration successful! Please login.";
                }
            } else {
                $error = $result;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">User Registration</h1>
            </div>
            <div class="nav-in-header">
                <a href="index.php">Home</a>
                <a href="user-login.php">Login</a>
            </div>
        </div>
    </header>

    <main>
        <div class="card">
            <h2>Create Account</h2>
            <p>Join our quiz community</p>

            <!-- Error Message -->
            <?php if($error): ?>
            <div class="message-area" style="background: #fee; color: #c00; padding: 12px; border-radius: 5px; margin: 15px 0; border: 1px solid #fcc;">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if($success): ?>
            <div class="message-area" style="background: #dfd; color: #090; padding: 12px; border-radius: 5px; margin: 15px 0; border: 1px solid #9f9;">
                <?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" action="">
                <div class="form-row">
                    <label for="fullname">Full Name</label>
                    <input type="text" id="fullname" name="fullname" 
                           placeholder="Enter your full name" 
                           value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>" 
                           required>
                </div>

                <div class="form-row">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" 
                           placeholder="Enter your email" 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                           required>
                </div>

                <div class="form-row">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" 
                           placeholder="Choose a username" 
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                           required>
                </div>

                <div class="form-row">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Create a password (min. 6 characters)" 
                           required>
                    <small style="color: #666; font-size: 0.9em; display: block; margin-top: 5px;">
                        Must be at least 6 characters
                    </small>
                </div>

                <div class="form-row">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" 
                           placeholder="Confirm your password" 
                           required>
                </div>

                <!-- Register Buttons -->
                <button type="submit" class="btn primary">Register</button>
                <button type="button" class="btn" onclick="window.location='user-login.php'">
                    Already have an account? Login
                </button>
                <button type="button" class="btn" onclick="window.location='index.php'">
                    Back to Home
                </button>
            </form>
            
            <!-- Demo Account Info -->
            <div style="margin-top: 30px; padding: 15px; background: #f0f8ff; border-radius: 8px; border-left: 4px solid #2196F3;">
                <h4 style="margin-top: 0; color: #1976D2;">Demo Account</h4>
                <p style="margin: 5px 0; font-size: 0.9em;">
                    <strong>Username:</strong> demo<br>
                    <strong>Password:</strong> demo123
                </p>
            </div>
        </div>
    </main>

    <script>
        // Password validation
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const minLength = 6;
            
            if (password.length > 0 && password.length < minLength) {
                this.style.borderColor = '#f44336';
            } else {
                this.style.borderColor = '';
            }
        });
        
        // Confirm password validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0 && password !== confirmPassword) {
                this.style.borderColor = '#f44336';
            } else {
                this.style.borderColor = '';
            }
        });
    </script>
</body>
</html>