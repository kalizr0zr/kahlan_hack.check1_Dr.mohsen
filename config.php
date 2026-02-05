<?php
$host = 'localhost'; 
$db   = 'kahlan_db'; 
$user = 'kahlan';    
$pass = 'Kahlan@2026'; 

// تأكد من السطر التالي (السطر 7) أنه مكتوب هكذا تماماً
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    // الاتصال باستخدام PDO وتفعيل وضع الأخطاء
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    die("خطأ في الاتصال: " . $e->getMessage());
}
?>
