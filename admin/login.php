<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once '../config/database.php';

$error = '';

if ($_POST) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, password, first_name, last_name, role FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please try again.';
            error_log("Login error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Dynah Music</title>
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="../assets/css/root.css">
    
    <style>
        body {
            font-family: var(--font-family-primary);
            background: linear-gradient(135deg, var(--primary-blue-600), var(--primary-blue-800));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: var(--space-4);
        }
        
        .login-container {
            background: var(--white);
            padding: var(--space-8);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-2xl);
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: var(--space-8);
        }
        
        .login-logo {
            width: 60px;
            height: 60px;
            border-radius: var(--radius-lg);
            margin: 0 auto var(--space-4);
            display: block;
        }
        
        .login-title {
            font-size: var(--text-2xl);
            font-weight: var(--font-bold);
            color: var(--text-primary);
            margin: 0 0 var(--space-2) 0;
        }
        
        .login-subtitle {
            color: var(--text-secondary);
            font-size: var(--text-sm);
            margin: 0;
        }
        
        .form-group {
            margin-bottom: var(--space-6);
        }
        
        .form-label {
            display: block;
            font-weight: var(--font-medium);
            color: var(--text-primary);
            margin-bottom: var(--space-2);
            font-size: var(--text-sm);
        }
        
        .form-input {
            width: 100%;
            padding: var(--space-3) var(--space-4);
            border: 2px solid var(--border-medium);
            border-radius: var(--radius-lg);
            font-size: var(--text-base);
            transition: var(--transition-colors);
            box-sizing: border-box;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-blue-500);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .login-btn {
            width: 100%;
            padding: var(--space-3) var(--space-4);
            background: var(--primary-blue-600);
            color: var(--white);
            border: none;
            border-radius: var(--radius-lg);
            font-size: var(--text-base);
            font-weight: var(--font-medium);
            cursor: pointer;
            transition: var(--transition-colors);
        }
        
        .login-btn:hover {
            background: var(--primary-blue-700);
        }
        
        .login-btn:disabled {
            background: var(--gray-400);
            cursor: not-allowed;
        }
        
        .error-message {
            background: var(--red-50);
            color: var(--red-700);
            padding: var(--space-3) var(--space-4);
            border-radius: var(--radius-md);
            margin-bottom: var(--space-6);
            font-size: var(--text-sm);
            border: 1px solid var(--red-200);
        }
        
        .back-link {
            text-align: center;
            margin-top: var(--space-6);
        }
        
        .back-link a {
            color: var(--primary-blue-600);
            text-decoration: none;
            font-size: var(--text-sm);
            transition: var(--transition-colors);
        }
        
        .back-link a:hover {
            color: var(--primary-blue-800);
            text-decoration: underline;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: var(--space-6);
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="../assets/images/logo.jpg" alt="Dynah Music" class="login-logo">
            <h1 class="login-title">Admin Login</h1>
            <p class="login-subtitle">Sign in to manage Dynah Music</p>
        </div>
        
        <?php if ($error): ?>
        <div class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    class="form-input" 
                    value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                    required
                    autocomplete="username"
                >
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    required
                    autocomplete="current-password"
                >
            </div>
            
            <button type="submit" class="login-btn">Sign In</button>
        </form>
        
        <div class="back-link">
            <a href="../index.php">← Back to Website</a>
        </div>
    </div>
</body>
</html>
