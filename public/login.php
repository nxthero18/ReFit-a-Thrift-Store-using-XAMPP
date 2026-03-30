<?php
$pageTitle = 'Login - ReFit';
require_once '../includes/header.php';
require_once '../includes/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    }
    
    if (empty($password)) {
        $errors[] = 'Password is required';
    }
    
    if (empty($errors)) {
        $db = new Database();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("SELECT user_id, name, email, password, user_type FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && verifyPassword($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            
            // Redirect based on user type
            if ($user['user_type'] === 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ./index.php');
            }
            exit();
        } else {
            $errors[] = 'Invalid email or password';
        }
    }
}
?>

<div class="form-container">
    <div class="form-header">
        <h2>Welcome Back</h2>
        <p>Sign in to your ReFit account</p>
    </div>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <form method="POST" data-validate>
        <div class="form-group">
            <label for="email">
                <i class="fas fa-envelope"></i>
                Email Address
            </label>
            <input type="email" id="email" name="email" required 
                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                   placeholder="Enter your email">
        </div>
        
        <div class="form-group">
            <label for="password">
                <i class="fas fa-lock"></i>
                Password
            </label>
            <input type="password" id="password" name="password" required
                   placeholder="Enter your password">
        </div>
        
        <button type="submit" class="btn btn-large" style="width: 100%;">
            <i class="fas fa-sign-in-alt"></i>
            Sign In
        </button>
    </form>
    
    <div class="text-center mt-lg">
        <p style="color: var(--neutral-warm-gray);">
            Don't have an account? 
            <a href="./register.php" style="color: var(--primary-sage); text-decoration: none; font-weight: var(--font-weight-medium);">
                Create one here
            </a>
        </p>
    </div>
    
    
</div>

<?php require_once '../includes/footer.php'; ?>
