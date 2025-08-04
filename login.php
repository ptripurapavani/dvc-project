<?php
require 'config.php';
session_start();

$message = ''; // To store success/error message

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['is_verified'] && $user['is_approved']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $message = "<div class='success'>✅ Login successful. Welcome, " . htmlspecialchars($user['name']) . "</div>";
                // ✅ Redirect to dashboard
        header("Location: dashboard.php");
        exit;
        } else {
            $message = "<div class='error'>❌ Please verify your email and wait for admin approval.</div>";
        }
    } else {
        $message = "<div class='error'>❌ Invalid email or password.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f1f1;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            justify-content: center;
        }

        .message-box {
            margin-top: 30px;
            width: 400px;
            text-align: center;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
        }

        .login-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            width: 320px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            margin-top: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #5b69e6;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #3f4fc4;
        }

        .links {
            text-align: center;
            margin-top: 15px;
        }

        .links a {
            color: #5b69e6;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <!-- ✅ Message displayed above the login box -->
    <?php if (!empty($message)) : ?>
        <div class="message-box"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="login-container">
        <h2>User Login</h2>
        <form method="POST" action="">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <div class="links">
            <a href="#">Forgot Password?</a><br><br>
            Don't have an account? <a href="register.php">Register</a>
        </div>
    </div>

</body>
</html>
