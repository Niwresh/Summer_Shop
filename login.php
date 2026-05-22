<?php
$page_title = "Login";
include 'includes/header.php';
require_once 'config/database.php';

$error = '';

// Hardcoded admin credentials
$ADMIN_EMAIL = 'admin@summershop.com';
$ADMIN_PASSWORD = 'Admin@123';
$ADMIN_USERNAME = 'summer_admin';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Please enter username and password";
    } else {
        // Check if it's the hardcoded admin
        if (($username === $ADMIN_EMAIL || $username === $ADMIN_USERNAME) && $password === $ADMIN_PASSWORD) {
            $_SESSION['user_id'] = 999;
            $_SESSION['username'] = $ADMIN_USERNAME;
            $_SESSION['full_name'] = 'Summer Shop Admin';
            $_SESSION['email'] = $ADMIN_EMAIL;
            $_SESSION['user_role'] = 'admin';
            
            // Redirect to admin dashboard in admin folder
            header('Location: admin/dashboard.php');
            exit();
        }
        
        // Check regular users
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_role'] = 'user';
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Invalid username/email or password";
        }
    }
}
?>

<div class="form-container">
    <h2><i class="fas fa-sign-in-alt"></i> Login to Your Account</h2>
    
    <?php if($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Username or Email</label>
            <input type="text" name="username" required>
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        
        <button type="submit" class="btn btn-submit">Login</button>
    </form>
    
    <p style="text-align: center; margin-top: 20px;">
        Don't have an account? <a href="register.php" style="color: #FF6347;">Register here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>