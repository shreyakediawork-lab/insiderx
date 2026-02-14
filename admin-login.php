<?php
session_start();
require_once 'includes/db.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin-dashboard.php');
    exit;
}

$page_title = 'Admin Login';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error_message = 'Please enter both username and password';
    } else {
        $stmt = $conn->prepare("SELECT id, password_hash, role FROM users WHERE username = ? AND role = 'admin'");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $username;
                header('Location: admin-dashboard.php');
                exit;
            } else {
                $error_message = 'Invalid username or password';
            }
        } else {
            $error_message = 'Invalid username or password';
        }
    }
}

include 'includes/header.php';
?>

<section class="section">
    <div class="container login-container">
        <div class="form-container">
            <h1>Admin Login</h1>
            <p style="text-align: center; color: var(--text-light); margin-bottom: 2rem;">
                Access the admin dashboard to manage events
            </p>
            
            <?php if ($error_message): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="admin-login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
            
            <p style="text-align: center; margin-top: 2rem; color: var(--text-light); font-size: 0.9rem;">
                Default credentials: admin / admin123
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
