<?php
$host = 'localhost';
$dbname = 'online_booking_db';
$username = 'root';
$password = ''; // Default XAMPP MySQL password is blank.

try {
    $pdo = new PDO(
        "mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die("Database connection failed. Check config.php and import db.sql. Error: " .
        htmlspecialchars($e->getMessage()));
}
?>
