<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user profile
$stmt = $pdo->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name           = $_POST['full_name'];
    $date_of_birth       = $_POST['date_of_birth'];
    $qualification       = $_POST['qualification'];
    $personal_designation= $_POST['personal_designation'];

    $company_name        = $_POST['company_name'];
    $company_designation = $_POST['company_designation'];
    $company_contact     = $_POST['company_contact'];
    $company_email       = $_POST['company_email'];
    $company_address     = $_POST['company_address'];
    $company_location    = $_POST['company_location'];

    $primary_phone       = $_POST['primary_phone'];
    $alternate_phone     = $_POST['alternate_phone'];

    $instagram           = $_POST['instagram'];
    $facebook            = $_POST['facebook'];
    $twitter             = $_POST['twitter'];
    $linkedin            = $_POST['linkedin'];
    $link1               = $_POST['link1'];
    $link2               = $_POST['link2'];
    $link3               = $_POST['link3'];
    $link4               = $_POST['link4'];

    $sql = "UPDATE user_profiles SET
        full_name=?, date_of_birth=?, qualification=?, personal_designation=?,
        company_name=?, company_designation=?, company_contact=?, company_email=?, company_address=?, company_location=?,
        primary_phone=?, alternate_phone=?,
        instagram=?, facebook=?, twitter=?, linkedin=?, link1=?, link2=?, link3=?, link4=?
        WHERE user_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $full_name, $date_of_birth, $qualification, $personal_designation,
        $company_name, $company_designation, $company_contact, $company_email, $company_address, $company_location,
        $primary_phone, $alternate_phone,
        $instagram, $facebook, $twitter, $linkedin, $link1, $link2, $link3, $link4,
        $user_id
    ]);

    echo "<div style='color: green; text-align:center;'>✅ Profile updated successfully.</div>";
    // Optional redirect: header("Location: dashboard.php"); exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { background: white; padding: 25px; border-radius: 10px; width: 600px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input, textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; padding: 12px; background: #5b69e6; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        button:hover { background: #3f4fc4; }
        label { font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Your Profile</h2>
    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name" value="<?= htmlspecialchars($profile['full_name']) ?>" required>

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" value="<?= htmlspecialchars($profile['date_of_birth']) ?>" required>

        <label>Qualification</label>
        <input type="text" name="qualification" value="<?= htmlspecialchars($profile['qualification']) ?>">

        <label>Personal Designation</label>
        <input type="text" name="personal_designation" value="<?= htmlspecialchars($profile['personal_designation']) ?>">

        <label>Company Name</label>
        <input type="text" name="company_name" value="<?= htmlspecialchars($profile['company_name']) ?>">

        <label>Company Designation</label>
        <input type="text" name="company_designation" value="<?= htmlspecialchars($profile['company_designation']) ?>">

        <label>Company Contact</label>
        <input type="text" name="company_contact" value="<?= htmlspecialchars($profile['company_contact']) ?>">

        <label>Company Email</label>
        <input type="email" name="company_email" value="<?= htmlspecialchars($profile['company_email']) ?>">

        <label>Company Address</label>
        <textarea name="company_address"><?= htmlspecialchars($profile['company_address']) ?></textarea>

        <label>Company Location</label>
        <input type="text" name="company_location" value="<?= htmlspecialchars($profile['company_location']) ?>">

        <label>Primary Number</label>
        <input type="text" name="primary_phone" value="<?= htmlspecialchars($profile['primary_phone']) ?>">

        <label>Alternate Number</label>
        <input type="text" name="alternate_phone" value="<?= htmlspecialchars($profile['alternate_phone']) ?>">

        <label>Instagram</label>
        <input type="text" name="instagram" value="<?= htmlspecialchars($profile['instagram']) ?>">

        <label>Facebook</label>
        <input type="text" name="facebook" value="<?= htmlspecialchars($profile['facebook']) ?>">

        <label>Twitter</label>
        <input type="text" name="twitter" value="<?= htmlspecialchars($profile['twitter']) ?>">

        <label>LinkedIn</label>
        <input type="text" name="linkedin" value="<?= htmlspecialchars($profile['linkedin']) ?>">

        <label>Other Link 1</label>
        <input type="text" name="link1" value="<?= htmlspecialchars($profile['link1']) ?>">

        <label>Other Link 2</label>
        <input type="text" name="link2" value="<?= htmlspecialchars($profile['link2']) ?>">

        <label>Other Link 3</label>
        <input type="text" name="link3" value="<?= htmlspecialchars($profile['link3']) ?>">

        <label>Other Link 4</label>
        <input type="text" name="link4" value="<?= htmlspecialchars($profile['link4']) ?>">

        <button type="submit">Save Changes</button>
    </form>
</div>
</body>
</html>
