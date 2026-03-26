<?php
session_start();
require_once '../config/database.php';

// If already logged in, redirect to home
if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

// Handle registration form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if(empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif(strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Check if email already exists
        $database = new Database();
        $db = $database->getConnection();
        
        $check_query = "SELECT id FROM users WHERE email = :email";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':email', $email);
        $check_stmt->execute();
        
        if($check_stmt->rowCount() > 0) {
            $error = 'Email already registered. Please login or use a different email.';
        } else {
            // Hash password and insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $insert_query = "INSERT INTO users (name, email, password, created_at) VALUES (:name, :email, :password, NOW())";
            $insert_stmt = $db->prepare($insert_query);
            $insert_stmt->bindParam(':name', $name);
            $insert_stmt->bindParam(':email', $email);
            $insert_stmt->bindParam(':password', $hashed_password);
            
            if($insert_stmt->execute()) {
                $success = 'Registration successful! You can now login.';
                // Clear form data
                $name = $email = '';
                // Redirect after 2 seconds
                header("refresh:2;url=login.php");
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Financial Literacy</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .register-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            margin: 20px;
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .register-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .register-header p {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .register-form {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
            font-size: 14px;
        }
        
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #f44336;
            animation: shake 0.5s ease;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #4caf50;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .password-strength {
            margin-top: 5px;
            font-size: 12px;
            transition: all 0.3s;
        }
        
        .password-requirements {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 12px;
        }
        
        .requirement {
            color: #666;
            margin: 5px 0;
            padding-left: 20px;
            position: relative;
        }
        
        .requirement:before {
            content: "○";
            position: absolute;
            left: 0;
            color: #999;
        }
        
        .requirement.valid:before {
            content: "✓";
            color: #4caf50;
        }
        
        .requirement.invalid:before {
            content: "✗";
            color: #f44336;
        }
        
        @media (max-width: 480px) {
            .register-header {
                padding: 30px;
            }
            .register-form {
                padding: 30px;
            }
            .register-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1>✨ Create Account</h1>
            <p>Start your financial journey today</p>
        </div>
        
        <div class="register-form">
            <?php if($error): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" onsubmit="return validateForm()">
                <div class="form-group">
                    <label>👤 Full Name</label>
                    <input type="text" name="name" required placeholder="Enter your full name" value="<?php echo htmlspecialchars($name ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>📧 Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email" value="<?php echo htmlspecialchars($email ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>🔒 Password</label>
                    <input type="password" id="password" name="password" required placeholder="Create a password" onkeyup="checkPasswordStrength(); updateRequirements();">
                    <div id="strengthMessage" class="password-strength"></div>
                </div>
                
                <div class="form-group">
                    <label>✓ Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirm_password" required placeholder="Confirm your password" onkeyup="checkPasswordMatch()">
                    <div id="matchMessage" class="password-strength"></div>
                </div>
                
                <div class="password-requirements" id="requirements">
                    <div class="requirement" id="req-length">At least 6 characters</div>
                    <div class="requirement" id="req-lower">Lowercase letter (a-z)</div>
                    <div class="requirement" id="req-upper">Uppercase letter (A-Z)</div>
                    <div class="requirement" id="req-number">Number (0-9)</div>
                    <div class="requirement" id="req-special">Special character (@$#&!)</div>
                </div>
                
                <button type="submit">🚀 Register Now</button>
            </form>
            
            <div class="login-link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>
    
    <script>
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthDiv = document.getElementById('strengthMessage');
            
            if(password.length === 0) {
                strengthDiv.innerHTML = '';
                return;
            }
            
            let strength = 0;
            let message = '';
            let color = '';
            
            if(password.length >= 8) strength++;
            if(password.match(/[a-z]+/)) strength++;
            if(password.match(/[A-Z]+/)) strength++;
            if(password.match(/[0-9]+/)) strength++;
            if(password.match(/[$@#&!]+/)) strength++;
            
            switch(strength) {
                case 1:
                    message = '⚠️ Very Weak Password';
                    color = '#f44336';
                    break;
                case 2:
                    message = '⚠️ Weak Password';
                    color = '#ff9800';
                    break;
                case 3:
                    message = '👍 Medium Password';
                    color = '#2196f3';
                    break;
                case 4:
                    message = '✅ Strong Password';
                    color = '#4caf50';
                    break;
                case 5:
                    message = '💪 Very Strong Password!';
                    color = '#4caf50';
                    break;
                default:
                    message = '❌ Very Weak Password';
                    color = '#f44336';
            }
            
            strengthDiv.innerHTML = message;
            strengthDiv.style.color = color;
            
            // Update strength bar if needed
            updateRequirements();
        }
        
        function updateRequirements() {
            const password = document.getElementById('password').value;
            
            // Length requirement
            const reqLength = document.getElementById('req-length');
            if(password.length >= 6) {
                reqLength.classList.add('valid');
                reqLength.classList.remove('invalid');
            } else {
                reqLength.classList.add('invalid');
                reqLength.classList.remove('valid');
            }
            
            // Lowercase requirement
            const reqLower = document.getElementById('req-lower');
            if(password.match(/[a-z]+/)) {
                reqLower.classList.add('valid');
                reqLower.classList.remove('invalid');
            } else {
                reqLower.classList.add('invalid');
                reqLower.classList.remove('valid');
            }
            
            // Uppercase requirement
            const reqUpper = document.getElementById('req-upper');
            if(password.match(/[A-Z]+/)) {
                reqUpper.classList.add('valid');
                reqUpper.classList.remove('invalid');
            } else {
                reqUpper.classList.add('invalid');
                reqUpper.classList.remove('valid');
            }
            
            // Number requirement
            const reqNumber = document.getElementById('req-number');
            if(password.match(/[0-9]+/)) {
                reqNumber.classList.add('valid');
                reqNumber.classList.remove('invalid');
            } else {
                reqNumber.classList.add('invalid');
                reqNumber.classList.remove('valid');
            }
            
            // Special character requirement
            const reqSpecial = document.getElementById('req-special');
            if(password.match(/[$@#&!]+/)) {
                reqSpecial.classList.add('valid');
                reqSpecial.classList.remove('invalid');
            } else {
                reqSpecial.classList.add('invalid');
                reqSpecial.classList.remove('valid');
            }
        }
        
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirmPassword').value;
            const matchDiv = document.getElementById('matchMessage');
            
            if(confirm.length === 0) {
                matchDiv.innerHTML = '';
                return;
            }
            
            if(password === confirm) {
                matchDiv.innerHTML = '✓ Passwords match!';
                matchDiv.style.color = '#4caf50';
            } else {
                matchDiv.innerHTML = '✗ Passwords do not match';
                matchDiv.style.color = '#f44336';
            }
        }
        
        function validateForm() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirmPassword').value;
            
            if(password !== confirm) {
                alert('❌ Passwords do not match!');
                return false;
            }
            
            if(password.length < 6) {
                alert('❌ Password must be at least 6 characters long!');
                return false;
            }
            
            // Optional: Check for at least one number
            if(!password.match(/[0-9]+/)) {
                if(confirm('Password doesn\'t contain numbers. Are you sure you want to continue?')) {
                    return true;
                }
                return false;
            }
            
            return true;
        }
        
        // Real-time password match checking
        document.getElementById('confirmPassword').addEventListener('keyup', function() {
            checkPasswordMatch();
        });
    </script>
</body>
</html>