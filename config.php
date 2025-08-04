<?php
$host = '127.0.0.1';
$db = 'digital_card_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;port=3307;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//    echo "✅ DB connected"; // Optional for testing
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
