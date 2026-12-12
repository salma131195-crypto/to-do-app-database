<?php
// db.php - ملف الاتصال بقاعدة البيانات
// الاستخدام في أي ملف:  require_once 'db.php';  ثم استخدموا المتغير $pdo

$host   = 'localhost';
$dbname = 'todo_app';
$user   = 'root';   // الافتراضي في XAMPP
$pass   = '';       // الافتراضي في XAMPP (فاضي)

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
