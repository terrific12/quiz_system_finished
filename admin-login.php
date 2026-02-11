<?php
// ADD THIS AT THE VERY TOP of admin-login.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/auth.php';

$error = '';

// Check if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admin-dashboard.php");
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
        $result = $auth->loginAdmin($username, $password);
        
        if ($result == 'success') {
            header("Location: admin-dashboard.php");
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
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="logo-container">
                <img src="assets/logo.png" alt="Quiz Logo" class="logo">
                <h1 class="header-title">Admin Login</h1>
            </div>
            <div class="nav-in-header">
                <a href="index.php">Back to Quiz</a>
            </div>
        </div>
    </header>

    <main>
        <div class="card">
            <h2>Admin Login</h2>
            <p>Enter your credentials to access the admin panel</p>

            <!-- Error Message -->
            <?php if($error): ?>
            <div class="message-area" style="background: #fee; color: #c00; padding: 10px; border-radius: 5px; margin: 10px 0;">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="">
                <div class="form-row">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter username" required>
                </div>

                <div class="form-row">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>

                <!-- Login Buttons -->
                <button type="submit" class="btn primary">Login</button>
                <button type="button" class="btn" onclick="window.location='index.php'">Back to Home</button>
            </form>
        </div>
    </main>
</body>
</html>