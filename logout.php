<?php
session_start();
session_unset(); // مسح جميع بيانات الجلسة
session_destroy(); // تدمير الجلسة نهائياً
header("Location: login.php"); // العودة لصفحة الدخول
exit();
?>
