<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // تشفير كلمة المرور قبل التخزين
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
    try {
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$user, $email, $hashed_password])) {
            echo "<script>alert(' تم انشاء الحساب بنجاح.. العميل الآن في القاعدة'); window.location='login.php';</script>";
        }
    } catch (PDOException $e) {
        echo "<div style='color:red; background:black; padding:10px;'>فشل في النظام: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بروتوكول التجنيد | كَهْلان</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@700;900&display=swap');
        
        body {
            margin: 0; background: #000; color: #00d4ff;
            font-family: 'Cairo', sans-serif;
            display: flex; justify-content: center; align-items: center;
            height: 100vh; overflow: hidden;
        }

        .bg-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), 
                        url('https://i.giphy.com/media/v1.Y2lkPTc5MGI3NjExM3N5Zmt4Z3R5N3V5Z3R5N3V5Z3R5N3V5Z3R5N3V5Z3R5N3V5Z3R5JmVwPXYxX2ludGVybmFsX2dpZl9ieV9pZCZjdD1n/QUY6LzT07D6U0/giphy.gif');
            z-index: -1; opacity: 0.4;
        }

        .reg-box {
            background: rgba(0, 10, 20, 0.9);
            padding: 40px; border: 2px solid #00d4ff;
            border-radius: 20px; width: 450px; text-align: center;
            box-shadow: 0 0 50px rgba(0, 212, 255, 0.3);
        }

        h2 { font-weight: 900; font-size: 2.2rem; margin-bottom: 25px; text-shadow: 0 0 15px #00d4ff; }

        input {
            width: 100%; padding: 15px; margin: 10px 0;
            background: rgba(255,255,255,0.05); border: 1px solid #00d4ff;
            color: #fff; border-radius: 10px; font-size: 1.1rem; font-weight: 700;
        }

        button {
            width: 100%; padding: 15px; background: #00d4ff; color: #000;
            border: none; border-radius: 10px; font-weight: 900; font-size: 1.3rem;
            cursor: pointer; transition: 0.4s; margin-top: 20px;
        }

        button:hover { background: #00ff87; box-shadow: 0 0 30px #00ff87; }

        /* قائمة التنبيه المهيبة (تظهر وتختفي تلقائياً) */
        #alert-box {
            visibility: hidden; min-width: 380px; background: #ff003c;
            color: white; text-align: center; border-radius: 15px;
            padding: 25px; position: fixed; z-index: 100; left: 50%;
            top: 50%; transform: translate(-50%, -50%);
            border: 4px solid #fff; font-weight: 900; line-height: 1.8;
            box-shadow: 0 0 100px rgba(255, 0, 60, 0.9);
        }

        #alert-box.show { visibility: visible; animation: popUpOut 6s forwards; }

        @keyframes popUpOut {
            0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; }
            10% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
            90% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
            100% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; }
        }
    </style>
</head>
<body>

<div class="bg-overlay"></div>

<div class="reg-box">
    <h2> انشا حساب جديد</h2>
    <form id="secureForm" method="POST">
        <input type="text" name="username" placeholder="الاسم المستعار (حروف فقط)" required>
        <input type="email" id="email" name="email" placeholder="البريد الاستخباراتي (example@mail.com)" required>
        <input type="password" id="pw" name="password" placeholder="كلمة المرور (رموز + أرقام + حروف)" required>
        <input type="password" id="cpw" placeholder="تأكيد كلمة المرور" required>
        <button type="submit">انشا حساب</button>
    </form>
</div>

<div id="alert-box">
    ⚠️ [ تحذير امني هااام ] ⚠️ <br><br>
    أنت تقوم بالتسجل الى النظام بكلمة مرور ضعيفة! <br>
    النظام لا يقبل إلا كلمة مرور معقدة التي تمتزج فيها: <br>
    (الحروف العظمى، الأرقام الصارمة، والرموز المشفرة). <br><br>
    عزز قوت الباسورد وأعد المحاولة فوراً..
</div>

<script>
    const form = document.getElementById('secureForm');
    const alertBox = document.getElementById('alert-box');

    form.onsubmit = function(e) {
        const pw = document.getElementById('pw').value;
        const cpw = document.getElementById('cpw').value;
        
        // الشرط: حرف واحد على الأقل، رقم واحد على الأقل، رمز واحد على الأقل، وطول لا يقل عن 8
        const strongPattern = /^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[!@#$%^&*])/;

        if (pw.length < 5 || !strongPattern.test(pw)) {
            e.preventDefault();
            alertBox.className = "show";
            // ستختفي القائمة بعد 6 ثوانٍ تلقائياً بفضل الـ CSS Animation
            setTimeout(() => { alertBox.className = ""; }, 6000);
            return false;
        }

        if (pw !== cpw) {
            e.preventDefault();
            alert("⚠️ تنبيه: كلمات المرور غير متطابقة!");
            return false;
        }
    };
</script>

</body>
</html>
