<?php include 'config.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        // Login logic
        $username = sanitize($_POST['username']);
        $password = sanitize($_POST['password']);
        
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header("Location: dashboard.php");
                exit();
            }
        }
        $login_error = "Invalid username or password";
        
    } elseif (isset($_POST['signup'])) {
        // Signup logic
        $username = sanitize($_POST['new_username']);
        $email = sanitize($_POST['email']);
        $password = sanitize($_POST['new_password']);
        $full_name = sanitize($_POST['full_name']);
        
        // Check if user exists
        $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        
        if ($check->get_result()->num_rows === 0) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
            
            if ($stmt->execute()) {
                $signup_success = "Account created successfully! Please login.";
            }
        } else {
            $signup_error = "Username or email already exists";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Clean Community</title>
    <style>
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            background: #f5f5f5;
        }
        
        .auth-box {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 2px solid #eee;
        }
        
        .tab {
            flex: 1;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }
        
        .tab.active {
            border-bottom: 3px solid #27ae60;
            font-weight: bold;
            color: #27ae60;
        }
        
        .form-section {
            display: none;
        }
        
        .form-section.active {
            display: block;
        }
        
        input {
            width: 100%;
            padding: 0.8rem;
            margin: 0.5rem 0 1rem 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        button {
            width: 100%;
            padding: 1rem;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        
        button:hover { background: #219653; }
        
        .error { color: #e74c3c; margin-bottom: 1rem; }
        .success { color: #27ae60; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">♻️ Clean Community</div>
        <div class="nav-links">
            <a href="index.php">← Back to Home</a>
        </div>
    </nav>
    
    <div class="auth-container">
        <div class="auth-box">
            <div class="tabs">
                <div class="tab active" onclick="showTab('login')">Login</div>
                <div class="tab" onclick="showTab('signup')">Sign Up</div>
            </div>
            
            <!-- Login Form -->
            <div id="login-form" class="form-section active">
                <h2>Login to Your Account</h2>
                <?php if(isset($login_error)): ?>
                    <div class="error"><?php echo $login_error; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="login">Login</button>
                </form>
            </div>
            
            <!-- Signup Form -->
            <div id="signup-form" class="form-section">
                <h2>Create New Account</h2>
                <?php if(isset($signup_error)): ?>
                    <div class="error"><?php echo $signup_error; ?></div>
                <?php endif; ?>
                <?php if(isset($signup_success)): ?>
                    <div class="success"><?php echo $signup_success; ?></div>
                <?php endif; ?>
                
                <form method="POST" onsubmit="return validateSignup()">
                    <input type="text" name="full_name" placeholder="Full Name" required>
                    <input type="text" name="new_username" placeholder="Username" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="new_password" id="new_password" placeholder="Password" required>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                    <button type="submit" name="signup">Create Account</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.form-section').forEach(section => section.classList.remove('active'));
            
            // Show selected tab
            document.querySelector(`.tab[onclick*="${tabName}"]`).classList.add('active');
            document.getElementById(`${tabName}-form`).classList.add('active');
        }
        
        function validateSignup() {
            const password = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;
            
            if (password !== confirm) {
                alert("Passwords don't match!");
                return false;
            }
            
            if (password.length < 6) {
                alert("Password must be at least 6 characters long!");
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>