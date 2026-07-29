<?php
session_start();
include "config.php";   // Database connection file

$message_sent = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $message = mysqli_real_escape_string($connection, $_POST['message']);

    // Insert into database
    $sql = "INSERT INTO contact_messages (name, email, message)
            VALUES ('$name', '$email', '$message')";

    if (mysqli_query($connection, $sql)) {
        $message_sent = true;
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Samraj Cafe</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            min-height: 100vh;
            padding-top: 70px;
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

        /* CONTAINER */
        .container {
            width: 90%;
            max-width: 700px;
            background: white;
            margin: 100px auto 50px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease-in-out;
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 35px;
            color: #333;
        }

        h1 span {
            font-size: 40px;
        }

        p {
            text-align: center;
            color: #555;
            margin-bottom: 20px;
            font-size: 18px;
        }

        label {
            font-weight: bold;
            font-size: 16px;
            color: #333;
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: 0.3s;
            font-family: inherit;
        }

        input:focus, textarea:focus {
            border-color: #ff6f91;
            box-shadow: 0px 0px 10px rgba(255,111,145,0.5);
            outline: none;
        }

        button {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff6f91, #ff9a9e);
            color: white;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 700;
            margin-top: 20px;
        }

        button:hover {
            background: linear-gradient(135deg, #ff3e6b, #ff6f91);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255,62,107,0.4);
        }

        /* Success Message */
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 5px solid #28a745;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Contact Info Box */
        .contact-info-box {
            margin-top: 30px;
            padding: 25px;
            background: linear-gradient(135deg, #fff0f6, #ffe8f0);
            border-radius: 15px;
            text-align: center;
        }

        .info-item {
            margin: 12px 0;
            font-size: 17px;
            color: #555;
            font-weight: 500;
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

            .container {
                width: 95%;
                padding: 25px;
                margin-top: 90px;
            }

            h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<!-- NAVIGATION BAR -->
<div class="navbar">
    <a href="index.php">🏠 Home</a>
    <a href="order.php">🍴 Menu</a>
    <a href="about.php">📘 About</a>
    <a href="contact.php" class="active">📞 Contact</a>
    <a href="feedback.php">⭐ Feedback</a>
    <a href="help.php">❓ Help</a>
    
    <?php if(isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
        <!-- If user is logged in, show My Account -->
        <a href="myaccount.php" class="btn-myaccount">👤 My Account</a>
    <?php else: ?>
        <!-- If user is not logged in, show Login and Register -->
        <a href="login.php" class="btn-login">🔒 Login</a>
        <a href="register.php" class="btn-register">📝 Register</a>
    <?php endif; ?>
</div>

<div class="container">
    
    <?php if ($message_sent): ?>
        <div class="success">🎉 Thank you! We received your message. We will contact you soon.</div>
    <?php endif; ?>

    <h1>Contact Us <span>📞</span></h1>
    <p>We would love to hear from you! Send us your message 💬</p>

    <form action="" method="POST">
        <label>Your Name 👤</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label>Your Email 📧</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Your Message 📝</label>
        <textarea name="message" rows="6" placeholder="Write your message..." required></textarea>

        <button type="submit">Send Message 🚀</button>
    </form>

    <div class="contact-info-box">
        <div class="info-item">📍 Address: Near bus stand vita, Vita, Sangli</div>
        <div class="info-item">📞 Phone: +91 7498151312</div>
        <div class="info-item">📧 Email: sanikachavan364@gmail.com</div>
        <div class="info-item">⏰ Time: 10:00 AM – 10:00 PM</div>
    </div>
</div>

</body>
</html>
