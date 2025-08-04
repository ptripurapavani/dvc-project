<?php
session_start();
require 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f4f4f4;
        }
        .profile-form {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }
        label {
            font-weight: bold;
        }
        button {
            background: #5b69e6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="profile-form">
    <h2>Personal Details</h2>

    <form method="POST" action="save_profile.php" enctype="multipart/form-data">
        <label>Profile Picture:</label>
        <input type="file" name="profile_pic"><br>

        <label>Full Name:</label>
        <input type="text" name="full_name" required>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth">

        <label>Qualification:</label>
        <input type="text" name="qualification">

        <label>Designation:</label>
        <input type="text" name="personal_designation">

        <!-- We’ll continue with professional details in the next step -->
        <button type="submit">Save & Continue</button>
    </form>
</div>

</body>
</html>
