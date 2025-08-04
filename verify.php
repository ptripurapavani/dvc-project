<?php
require 'config.php';

$token = $_GET['token'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM email_tokens WHERE token = ? AND is_used = 0 AND expires_at > NOW()");
$stmt->execute([$token]);
$tokenData = $stmt->fetch();

if ($tokenData) {
    $stmt = $pdo->prepare("UPDATE users SET is_verified = 1 WHERE id = ?");
    $stmt->execute([$tokenData['user_id']]);

    $stmt = $pdo->prepare("UPDATE email_tokens SET is_used = 1 WHERE id = ?");
    $stmt->execute([$tokenData['id']]);

    echo "✅ Your email has been verified.";
} else {
    echo "❌ Invalid or expired token.";
}
?>
