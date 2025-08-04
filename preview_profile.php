<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];



// Fetch user profile data
$stmt = $pdo->prepare("SELECT * FROM user_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .section {
            margin-bottom: 30px;
        }

        .section h3 {
            color: #5b69e6;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        .info {
            margin: 10px 0;
        }

        .info label {
            font-weight: bold;
        }

        .profile-pic, .company-logo {
            max-width: 100px;
            border-radius: 8px;
        }

        .links a {
            display: inline-block;
            margin-right: 10px;
            color: #3f4fc4;
            text-decoration: none;
        }

        .logout-btn {
            background: #ff5e5e;
            color: white;
            border: none;
            padding: 10px 20px;
            float: right;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
    <h2>Welcome, <?php echo htmlspecialchars($profile['full_name']); ?></h2>

    <div class="section">
        <h3>👤 Personal Details</h3>
        <?php if ($profile['profile_pic']): ?>
            <img src="uploads/<?php echo $profile['profile_pic']; ?>" class="profile-pic">
        <?php endif; ?>
        <div class="info"><label>DOB:</label> <?php echo $profile['date_of_birth']; ?></div>
        <div class="info"><label>Qualification:</label> <?php echo $profile['qualification']; ?></div>
        <div class="info"><label>Designation:</label> <?php echo $profile['personal_designation']; ?></div>
    </div>

    <div class="section">
        <h3>🏢 Professional Details</h3>
        <div class="info"><label>Company:</label> <?php echo $profile['company_name']; ?></div>
        <div class="info"><label>Designation:</label> <?php echo $profile['company_designation']; ?></div>
        <div class="info"><label>Contact:</label> <?php echo $profile['company_contact']; ?></div>
        <div class="info"><label>Email:</label> <?php echo $profile['company_email']; ?></div>
        <div class="info"><label>Address:</label> <?php echo $profile['company_address']; ?></div>
        <div class="info"><label>Location:</label> <?php echo $profile['company_location']; ?></div>
    </div>

    <div class="section">
        <h3>📞 Communication</h3>
        <div class="info"><label>Primary Number:</label> <?php echo $profile['primary_phone']; ?></div>
        <div class="info"><label>Alternate Number:</label> <?php echo $profile['alternate_phone']; ?></div>
    </div>

    <div class="section">
        <h3>🔗 Social Links</h3>
        <div class="links">
            <?php if ($profile['instagram']): ?><a href="<?php echo $profile['instagram']; ?>" target="_blank">Instagram</a><?php endif; ?>
            <?php if ($profile['facebook']): ?><a href="<?php echo $profile['facebook']; ?>" target="_blank">Facebook</a><?php endif; ?>
            <?php if ($profile['twitter']): ?><a href="<?php echo $profile['twitter']; ?>" target="_blank">Twitter</a><?php endif; ?>
            <?php if ($profile['linkedin']): ?><a href="<?php echo $profile['linkedin']; ?>" target="_blank">LinkedIn</a><?php endif; ?>
            <?php if ($profile['link1']): ?><a href="<?php echo $profile['link1']; ?>" target="_blank">Link 1</a><?php endif; ?>
            <?php if ($profile['link2']): ?><a href="<?php echo $profile['link2']; ?>" target="_blank">Link 2</a><?php endif; ?>
            <?php if ($profile['link3']): ?><a href="<?php echo $profile['link3']; ?>" target="_blank">Link 3</a><?php endif; ?>
            <?php if ($profile['link4']): ?><a href="<?php echo $profile['link4']; ?>" target="_blank">Link 4</a><?php endif; ?>
        </div>
    </div>
    <div style="text-align: center; margin-top: 20px;">
    <a href="edit_profile.php">
        <button style="background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
            ✏️ Edit Profile
        </button>
    </a>
</div>

</div>

</body>
</html>
