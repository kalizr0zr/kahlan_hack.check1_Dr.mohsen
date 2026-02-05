<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // التحقق من تطابق كلمات المرور برمجياً أيضاً للأمان
    if ($pass !== $confirm_pass) {
        echo "<script>alert('فشل النظام: كلمات المرور غير متطابقة!');</script>";
    } else {
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
        try {
            $sql = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$user, $hashed_password, $email])) {
                echo "<script>alert('تم تسجيل العميل بنجاح في قاعدة البيانات'); window.location='login.php';</script>";
            }
        } catch (PDOException $e) {
            echo "خطأ أمني: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تجنيد عميل جديد | كَهْلان</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@600;900&display=swap');
        
        body {
            background: #050a0f;
            color: #00d4ff;
            font-family: 'Cairo', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        /* حاوية التسجيل */
        .register-card {
            background: rgba(0, 20, 40, 0.9);
            padding: 40px;
            border: 2px solid #00d4ff;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 212, 255, 0.3);
            width: 400px;
            text-align: center;
        }

        h2 { font-weight: 900; margin-bottom: 30px; text-shadow: 0 0 10px #00d4ff; }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #00d4ff;
            color: white;
            border-radius: 5px;
            box-sizing: border-box;
            outline: none;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #00d4ff;
            color: #000;
            border: none;
            font-weight: 900;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        button:hover { background: #00ff87; box-shadow: 0 0 20px #00ff87; }

        /* القائمة المنبثقة (التنبيه المهيب) */
        #security-toast {
            visibility: hidden;
            min-width: 300px;
            background-color: #ff003c;
            color: #fff;
            text-align: center;
            border-radius: 10px;
            padding: 20px;
            position: fixed;
            z-index: 1000;
            left: 50%;
            bottom: 50px;
            transform: translateX(-50%);
            border: 2px solid #fff;
            box-shadow: 0 0 50px rgba(255, 0, 60, 0.6);
            font-weight: 900;
        }

        #security-toast.show {
            visibility: visible;
            animation: fadeInOut 6s forwards;
        }

        @keyframes fadeInOut {
            0% { bottom: 0; opacity: 0; }
            10% { bottom: 50px; opacity: 1; }
            90% { bottom: 50px; opacity: 1; }
            100% { bottom: 0; opacity: 0; }
        }
    </style>
</head>
<body>

<div class="register-card">
    <h2>تشفير بيانات عميل جديد</h2>
    <form id="regForm" method="POST">
        <input type="text" name="username" placeholder="اسم العميل المستعار" required>
        <input type="email" name="email" id="email" placeholder="البريد الإلكتروني المشفر" required>
        <input type="password" id="pass" name="password" placeholder="كلمة المرور السيبرانية" required>
        <input type="password" id="confirm_pass" name="confirm_password" placeholder="تأكيد الشفرة" required>
        <button type="submit">بدء إجراءات التجنيد</button>
    </form>
</div>

<div id="security-toast">
    🚫 [ اختراق لبروتوكول الأمان ] 🚫 <br>
    شفرتك ضعيفة جداً! لتجنب الكسر الاستخباراتي، يجب أن يمتزج رمزك بـ (حروف، أرقام، ورموز خاصة). <br>
    أعد صياغة قوتك فوراً!
</div>

<script>
    const form = document.getElementById('regForm');
    const toast = document.getElementById('security-toast');

    form.onsubmit = function(e) {
        const pass = document.getElementById('pass').value;
        const confirm = document.getElementById('confirm_pass').value;
        
        // فحص القوة (Regex): حرف، رقم، رمز، وطول 8 على الأقل
        const strongRegex = /^(?=.*[a-z])(?=.*[0-9])(?=.*[!@#$%^&*])(?=.{8,})/;

        if (!strongRegex.test(pass)) {
            e.preventDefault(); // منع الإرسال
            toast.className = "show";
            setTimeout(function(){ toast.className = toast.className.replace("show", ""); }, 6000);
            return false;
        }

        if (pass !== confirm) {
            e.preventDefault();
            alert("تنبيه: كلمات المرور غير متطابقة!");
            return false;
        }
    };
</script>

</body>
</html>
