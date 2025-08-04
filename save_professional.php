<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle uploaded company logo
$companyLogoName = '';
if (!empty($_FILES['company_logo']['name'])) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $companyLogoName = time() . '_' . basename($_FILES['company_logo']['name']);
    $targetPath = $uploadDir . $companyLogoName;
    move_uploaded_file($_FILES['company_logo']['tmp_name'], $targetPath);
}

// Collect form data
$company_name        = $_POST['company_name'];
$designation         = $_POST['designation'];
$company_contact     = $_POST['company_contact'];
$company_email       = $_POST['company_email'];
$company_address     = $_POST['company_address'];
$company_location    = $_POST['company_location'];

// Update user_profiles table
$stmt = $pdo->prepare("UPDATE user_profiles SET 
    company_name=?, company_designation=?, company_logo=?, company_contact=?, 
    company_email=?, company_address=?, company_location=?
    WHERE user_id=?");
$stmt->execute([
    $company_name, $designation, $companyLogoName, $company_contact,
    $company_email, $company_address, $company_location, $user_id
]);

// Redirect to communication form
header("Location: profile_communication.php");
exit;
?>
