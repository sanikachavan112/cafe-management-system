<?php
session_start();
include("config.php");

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'Admin') {
        header("Location: admin/admin_dashboard.php");
    } else {
        header("Location: order.php");
    }
    exit();
}

$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = $_POST['password'];
    $selected_role = $_POST['role'];
    
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($connection, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            if ($user['role'] === $selected_role) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['fname'] = $user['fname'];
                $_SESSION['lname'] = $user['lname'];
                $_SESSION['role'] = $user['role'];
                
                if ($user['role'] === 'Admin') {
                    header("Location: admin/admin_dashboard.php");
                } else {
                    header("Location: order.php");
                }
                exit();
            } else {
                $error = "Selected role doesn't match your account!";
            }
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No account found with this email!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Samraj Cafe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 25%, #ff9a9e 50%, #fad0c4 75%, #ffecd2 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Animated Background Elements */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .floating-shape {
            position: absolute;
            opacity: 0.15;
            animation: float 15s infinite ease-in-out;
        }

        .shape1 {
            top: 10%;
            left: 10%;
            font-size: 100px;
            animation-delay: 0s;
        }

        .shape2 {
            top: 60%;
            left: 80%;
            font-size: 80px;
            animation-delay: 2s;
        }

        .shape3 {
            top: 80%;
            left: 20%;
            font-size: 120px;
            animation-delay: 4s;
        }

        .shape4 {
            top: 30%;
            left: 70%;
            font-size: 90px;
            animation-delay: 6s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(180deg);
            }
        }

        /* ===== NAVIGATION BAR (SAME AS INDEX.PHP) ===== */
        .navbar {
            width: 100%;
            padding: 18px 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 35px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar a {
            color: #333;
            font-size: 18px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            padding: 8px 15px;
            border-radius: 8px;
        }

        .navbar a:hover {
            background: linear-gradient(135deg, #ff9966, #ff5e62);
            color: white;
        }

        .navbar a.active {
            background: linear-gradient(135deg, #ff9966, #ff5e62);
            color: white;
        }

        /* LOGIN/REGISTER/MY ACCOUNT BUTTONS */
        .btn-login, .btn-register, .btn-myaccount {
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
            margin-left: 10px;
        }

        .btn-login {
            background: linear-gradient(135deg, #ff6b9d, #c06c84);
            color: white;
        }

        .btn-register {
            background: linear-gradient(135deg, #ffa751, #ffe259);
            color: white;
        }

        .btn-myaccount {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-login:hover, .btn-register:hover, .btn-myaccount:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        /* Login Container */
        .login-container {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 70px);
            padding: 100px 20px 40px;
        }

        .login-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 50px 45px;
            border-radius: 30px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 450px;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
            border: 2px solid rgba(255,255,255,0.8);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, #ff6b6b, #ee5a6f, #ff9a9e, #ee5a6f, #ff6b6b);
            background-size: 200% 100%;
            animation: shimmer 3s linear infinite;
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Login Header */
        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-icon {
            font-size: 60px;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .login-title {
            font-size: 32px;
            font-weight: 800;
            color: #333;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #666;
            font-size: 15px;
        }

        /* Error Alert */
        .error-alert {
            background: #fee;
            border: 2px solid #fcc;
            color: #c33;
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #ff6b6b;
            box-shadow: 0 0 0 4px rgba(255,107,107,0.1);
        }

        /* Role Selector */
        .role-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 10px;
        }

        .role-option {
            position: relative;
        }

        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .role-label {
            display: block;
            padding: 12px 10px;
            background: #f5f5f5;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 13px;
        }

        .role-option input[type="radio"]:checked + .role-label {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            border-color: #ff6b6b;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255,107,107,0.3);
        }

        .role-label:hover {
            transform: translateY(-2px);
            border-color: #ff6b6b;
        }

        /* Login Button */
        .login-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255,107,107,0.4);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* Register Link */
        .register-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
            color: #666;
            font-size: 15px;
        }

        .register-link a {
            color: #ff6b6b;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .register-link a:hover {
            color: #ee5a6f;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                gap: 15px;
                padding: 12px;
                flex-wrap: wrap;
            }

            .navbar a {
                font-size: 14px;
                padding: 6px 10px;
            }

            .btn-login, .btn-register, .btn-myaccount {
                padding: 8px 15px;
                font-size: 14px;
            }

            .login-box {
                padding: 35px 25px;
            }

            .role-selector {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- Background Animation -->
<div class="bg-animation">
    <div class="floating-shape shape1">☕</div>
    <div class="floating-shape shape2">🍕</div>
    <div class="floating-shape shape3">🍰</div>
    <div class="floating-shape shape4">🍔</div>
</div>

<!-- NAVIGATION BAR -->
<div class="navbar">
    <a href="index.php">🏠 Home</a>
    <a href="order.php">🍴 Menu</a>
    <a href="about.php">📘 About</a>
    <a href="contact.php">📞 Contact</a>
    <a href="feedback.php">⭐ Feedback</a>
    <a href="help.php">❓ Help</a>
    
    <?php if(isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
        <!-- If user is logged in, show My Account -->
        <a href="myaccount.php" class="btn-myaccount">👤 My Account</a>
    <?php else: ?>
        <!-- If user is not logged in, show Login and Register -->
        <a href="login.php" class="btn-login active">🔒 Login</a>
        <a href="register.php" class="btn-register">📝 Register</a>
    <?php endif; ?>
</div>

<!-- Login Container -->
<div class="login-container">
    <div class="login-box">
        <!-- Login Header -->
        <div class="login-header">
            <div class="login-icon">🔐</div>
            <h1 class="login-title">Welcome Back!</h1>
            <p class="login-subtitle">Login to access your account</p>
        </div>

        <!-- Error Alert -->
        <?php if ($error): ?>
            <div class="error-alert">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST">
            <!-- Email -->
            <div class="form-group">
                <label>
                    <i class="fas fa-envelope"></i>
                    Email Address
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control" 
                        placeholder="Enter your email"
                        required
                        autocomplete="email"
                    >
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label>
                    <i class="fas fa-lock"></i>
                    Password
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                </div>
            </div>

            <!-- Role Selector -->
            <div class="form-group">
                <label>
                    <i class="fas fa-user-tag"></i>
                    Select Your Role
                </label>
                <div class="role-selector">
                    <div class="role-option">
                        <input type="radio" name="role" id="customer" value="Customer" checked>
                        <label for="customer" class="role-label">
                            🛍️ Customer
                        </label>
                    </div>
                   
                    <div class="role-option">
                        <input type="radio" name="role" id="admin" value="Admin">
                        <label for="admin" class="role-label">
                            👨‍💼 Admin
                        </label>
                    </div>
                </div>
            </div>

            <!-- Login Button -->
            <button type="submit" name="login" class="login-btn">
                <i class="fas fa-sign-in-alt"></i>
                Login Now
            </button>
        </form>

        <!-- Register Link -->
        <div class="register-link">
            New user? <a href="register.php">Create an account</a>
        </div>
    </div>
</div>

</body>
</html>