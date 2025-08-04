<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle uploaded profile picture
$profilePicName = '';
if (!empty($_FILES['profile_pic']['name'])) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $profilePicName = time() . '_' . basename($_FILES['profile_pic']['name']);
    $targetPath = $uploadDir . $profilePicName;

    move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetPath);
}

// Sanitize & collect form data
$name         = $_POST['full_name'];
$dob          = $_POST['date_of_birth'];
$qualification= $_POST['qualification'];
$designation  = $_POST['personal_designation'];


// Check if profile already exists
$stmt = $pdo->prepare("SELECT id FROM user_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

if ($profile) {
    // ✅ Update existing
$sql = "UPDATE user_profiles SET full_name=?, date_of_birth=?, qualification=?, personal_designation=?, profile_pic=? WHERE user_id=?";
$pdo->prepare($sql)->execute([$name, $dob, $qualification, $designation, $profilePicName, $user_id]);

} else {
    // ✅ Insert new
$sql = "INSERT INTO user_profiles (user_id, full_name, date_of_birth, qualification, personal_designation, profile_pic)
        VALUES (?, ?, ?, ?, ?, ?)";
$pdo->prepare($sql)->execute([$user_id, $name, $dob, $qualification, $designation, $profilePicName]);


}

// Redirect to next form (Professional Details)
header("Location: profile_professional.php");
exit;
?>
