<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Professional Details</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #5b69e6;
            color: white;
            border: none;
            border-radius: 4px;
        }

        button:hover {
            background: #3f4fc4;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Professional Details</h2>
    <form method="POST" action="save_professional.php" enctype="multipart/form-data">
        <label>Currently Working Company</label>
        <input type="text" name="company_name" required>

        <label>Designation</label>
        <input type="text" name="designation" required>

        <label>Company Logo</label>
        <input type="file" name="company_logo" accept="image/*" required>

        <label>Company Contact Number</label>
        <input type="text" name="company_contact" required>

        <label>Company Email</label>
        <input type="email" name="company_email" required>

        <label>Company Address</label>
        <textarea name="company_address" rows="3" required></textarea>

        <label>Company Location (Google Map URL or City)</label>
        <input type="text" name="company_location" required>

        <button type="submit">Save & Continue</button>
    </form>
</div>

</body>
</html>
