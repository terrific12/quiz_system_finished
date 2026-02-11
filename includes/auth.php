<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

class Auth {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        
        if ($this->conn === null) {
            die("Database connection failed. Please check your configuration.");
        }
    }

    // ========== USER REGISTRATION ==========
    public function register($fullname, $email, $username, $password) {
        try {
            // Check if user exists
            $query = "SELECT id FROM users WHERE email = :email OR username = :username";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if($stmt->rowCount() > 0) {
                return "User already exists!";
            }
            
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $query = "INSERT INTO users (fullname, email, username, password) 
                      VALUES (:fullname, :email, :username, :password)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashed_password);
            
            if($stmt->execute()) {
                return "success";
            }
            return "Registration failed!";
        } catch(PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    // ========== USER LOGIN ==========
    public function loginUser($username, $password) {
        try {
            $query = "SELECT * FROM users WHERE username = :username OR email = :username";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if(password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['fullname'] = $user['fullname'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['email'] = $user['email'];
                    return "success";
                }
            }
            return "Invalid credentials!";
        } catch(PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    // ========== ADMIN LOGIN ==========
    public function loginAdmin($username, $password) {
        try {
            $query = "SELECT * FROM admins WHERE username = :username";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if($stmt->rowCount() > 0) {
                $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                if(password_verify($password, $admin['password'])) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    $_SESSION['admin_fullname'] = $admin['fullname'];
                    return "success";
                }
            }
            return "Invalid admin credentials!";
        } catch(PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    // ========== CHECK LOGIN STATUS ==========
    public function isUserLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdminLoggedIn() {
        return isset($_SESSION['admin_id']);
    }

    // ========== GET CURRENT USER INFO ==========
    public function getCurrentUser() {
        if ($this->isUserLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'fullname' => $_SESSION['fullname'],
                'email' => $_SESSION['email'],
                'role' => $_SESSION['role']
            ];
        }
        return null;
    }

    public function getCurrentAdmin() {
        if ($this->isAdminLoggedIn()) {
            return [
                'id' => $_SESSION['admin_id'],
                'username' => $_SESSION['admin_username'],
                'fullname' => $_SESSION['admin_fullname']
            ];
        }
        return null;
    }

    // ========== LOGOUT ==========
    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit();
    }

    // ========== VALIDATION METHODS ==========
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public function validatePassword($password) {
        return strlen($password) >= 6;
    }

    // ========== CHECK IF USER EXISTS ==========
    public function userExists($username, $email) {
        try {
            $query = "SELECT id FROM users WHERE username = :username OR email = :email";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch(PDOException $e) {
            return false;
        }
    }

    // ========== UPDATE USER PROFILE ==========
    public function updateProfile($user_id, $fullname, $email) {
        try {
            $query = "UPDATE users SET fullname = :fullname, email = :email WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $user_id);
            
            if($stmt->execute()) {
                // Update session
                $_SESSION['fullname'] = $fullname;
                $_SESSION['email'] = $email;
                return "success";
            }
            return "Update failed!";
        } catch(PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    // ========== CHANGE PASSWORD ==========
    public function changePassword($user_id, $current_password, $new_password) {
        try {
            // Get current password hash
            $query = "SELECT password FROM users WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();
            
            if($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Verify current password
                if(password_verify($current_password, $user['password'])) {
                    // Hash new password
                    $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    // Update password
                    $query = "UPDATE users SET password = :password WHERE id = :id";
                    $stmt = $this->conn->prepare($query);
                    $stmt->bindParam(':password', $new_hashed_password);
                    $stmt->bindParam(':id', $user_id);
                    
                    if($stmt->execute()) {
                        return "success";
                    }
                    return "Password update failed!";
                }
                return "Current password is incorrect!";
            }
            return "User not found!";
        } catch(PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }
}
?>