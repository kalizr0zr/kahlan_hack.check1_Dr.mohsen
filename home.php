<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشروع فحص الاختراق | كَهْلان فتحي</title>
    <style>
        :root {
            --primary-color: #00d4ff;
            --bg-dark: #0a0b10;
            --glass: rgba(255, 255, 255, 0.1);
        }

        body {
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at center, #1b2735 0%, #090a0f 100%);
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* شريط علوي احترافي */
        header {
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--glass);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 212, 255, 0.3);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(0, 212, 255, 0.1);
            padding: 5px 20px;
            border-radius: 50px;
            border: 1px solid var(--primary-color);
        }

        .user-icon {
            font-size: 24px;
        }

        /* المحتوى الرئيسي */
        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero-card {
            background: var(--glass);
            padding: 60px;
            border-radius: 30px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            max-width: 800px;
            animation: slideUp 1s ease-out;
        }

        h1 {
            font-size: 2.5rem;
            background: linear-gradient(to right, #00d4ff, #00ff87);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
        }

        .info-text {
            font-size: 1.2rem;
            line-height: 1.8;
            color: #ccc;
        }

        .highlight {
            color: var(--primary-color);
            font-weight: bold;
            border-bottom: 1px dashed var(--primary-color);
        }

        .footer-info {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        /* الأزرار */
        .btn {
            padding: 12px 30px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
            margin: 10px;
        }

        .btn-logout {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: white;
            border: none;
        }

        .btn-logout:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(255, 65, 108, 0.5);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <span style="color:var(--primary-color); font-weight:bold; font-size: 20px;">SECURITY LAB v1.0</span>
    </div>
    
    <div class="user-profile">
        <span class="user-icon">👤</span>
        <span>المستخدم الحالي: <strong><?php echo $_SESSION['user']; ?></strong></span>
        <a href="logout.php" class="btn btn-logout" style="padding: 5px 15px; font-size: 13px;">خروج</a>
    </div>
</header>

<div class="main-content">
    <div class="hero-card">
        <h1>مرحباً بكم في التكليف الأول: فحص الاختراق</h1>
        
        <div class="info-text">
            <p>تم إنجاز هذا النظام البرمجي المتكامل كجزء من متطلبات مادة الأمن السيبراني،</p>
            <p>والذي يركز على تطبيق معايير الاتصال الآمن <span class="highlight">PDO</span> وحماية البيانات عبر <span class="highlight">Hashing</span>.</p>
        </div>

        <div class="footer-info">
            <p style="font-size: 1.1rem;">تحت إشراف مدرس العملي القدير:</p>
            <h3 style="color: #00ff87;">المهندس محسن النقيب</h3>
            <hr style="width: 50px; border: 1px solid var(--primary-color);">
            <p>إعداد الطالب:</p>
            <h2 style="letter-spacing: 2px;">كَهْلان فتحي عثمان</h2>
        </div>
    </div>
</div>

</body>
</html>
