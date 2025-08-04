<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $primary_number    = $_POST['primary_phone'];
    $alternate_number  = $_POST['alternate_phone'];
    $instagram         = $_POST['instagram'];
    $facebook          = $_POST['facebook'];
    $twitter           = $_POST['twitter'];
    $linkedin          = $_POST['linkedin'];
    $link1             = $_POST['link1'];
    $link2             = $_POST['link2'];
    $link3             = $_POST['link3'];
    $link4             = $_POST['link4'];

    // Update the profile row
    $sql = "UPDATE user_profiles SET 
                primary_phone = ?, 
                alternate_phone = ?, 
                instagram = ?, 
                facebook = ?, 
                twitter = ?, 
                linkedin = ?, 
                link1 = ?, 
                link2 = ?, 
                link3 = ?,
                link4 = ?
            WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $primary_number, $alternate_number,
        $instagram, $facebook, $twitter, $linkedin,
        $link1, $link2, $link3, $link4,
        $user_id
    ]);

    $success = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Communication & Social Details</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="url"] {
            width: 100%;
            padding: 10px;
            margin: 6px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #5b69e6;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #3f4fc4;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }
    </style>

    <?php if ($success): ?>
    <!-- Auto redirect after 2 seconds -->
    <meta http-equiv="refresh" content="2;url=dashboard.php">
    <?php endif; ?>
</head>
<body>

<div class="container">
    <?php if ($success): ?>
        <div class="success">✅ Communication & Social details saved successfully. Redirecting...</div>
    <?php else: ?>
        <h2>Communication Details</h2>
        <form method="POST">
            <label>Primary Number:</label>
            <input type="text" name="primary_phone" required>

            <label>Alternate Number:</label>
            <input type="text" name="alternate_phone">

            <h2>Social Media Links</h2>
            <label>Instagram:</label>
            <input type="text" name="instagram">

            <label>Facebook:</label>
            <input type="text" name="facebook">

            <label>Twitter:</label>
            <input type="text" name="twitter">

            <label>LinkedIn:</label>
            <input type="text" name="linkedin">

            <label>Other Link 1:</label>
            <input type="text" name="link1">

            <label>Other Link 2:</label>
            <input type="text" name="link2">

            <label>Other Link 3:</label>
            <input type="text" name="link3">

            <label>Other Link 4:</label>
            <input type="text" name="link4">

            <button type="submit">Save</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
