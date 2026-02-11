<?php
// ADD THIS AT THE VERY TOP of user-login.php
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
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $auth = new Auth();
        $result = $auth->loginUser($username, $password);
        
        if ($result == 'success') {
            header("Location: user-dashboard.php");
            exit();
        } else {
            $error = $result;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">User Login</h1>
            </div>
            <div class="nav-in-header">
                <a href="index.php">Home</a>
                <a href="user-register.php">Register</a>
            </div>
        </div>
    </header>

    <main>
        <div class="card">
            <h2>User Login</h2>
            <p>Enter your credentials to access your account</p>

            <!-- Error Message -->
            <?php if($error): ?>
            <div class="message-area" style="background: #fee; color: #c00; padding: 10px; border-radius: 5px; margin: 10px 0;">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if($success): ?>
            <div class="message-area" style="background: #dfd; color: #090; padding: 10px; border-radius: 5px; margin: 10px 0;">
                <?php echo htmlspecialchars($success); ?>
            </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="">
                <div class="form-row">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" placeholder="Enter username or email" required>
                </div>

                <div class="form-row">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>

                <!-- Login Buttons -->
                <button type="submit" class="btn primary">Login</button>
                <button type="button" class="btn" onclick="window.location='user-register.php'">Don't have an account? Register</button>
                <button type="button" class="btn" onclick="window.location='index.php'">Back to Home</button>
            </form>
        </div>
    </main>
</body>
</html>