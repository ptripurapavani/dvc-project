<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $mobile   = $_POST['mobile'];
    if ($check->rowCount() > 0) {
        $msg = "❌ Email already registered. Please use a different email.";
    }else{

    // Insert user with default unverified and unapproved
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, mobile, is_verified, is_approved) VALUES (?, ?, ?, ?, 0, 0)");
    $stmt->execute([$name, $email, $password, $mobile]);
    $user_id = $pdo->lastInsertId();

    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

    $stmt = $pdo->prepare("INSERT INTO email_tokens (user_id, token, expires_at) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $token, $expires]);

    $verifyLink = "http://localhost/dvc-project/verify.php?token=$token";
    $subject = "Verify Your Email";
    $message = "Hi $name,\nPlease verify your email: $verifyLink";
    $headers = "From: CPS Embedded <noreply@cpsembedded.com>\r\n";

    // mail($email, $subject, $message, $headers); // Enable when SMTP setup is ready

    $msg = "✅ Registration successful. Check email to verify.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            width: 340px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }

        .links {
            text-align: center;
            margin-top: 10px;
        }

        .links a {
            color: #28a745;
            text-decoration: none;
        }

        .message {
            text-align: center;
            padding: 10px;
            background: #d4edda;
            color: #155724;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>User Registration</h2>

        <?php if (!empty($msg)) echo "<div class='message'>$msg</div>"; ?>

        <form method="POST" action="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="mobile" placeholder="Mobile Number" required>
            <button type="submit">Register</button>
        </form>

        <div class="links">
            Already have an account? <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>
