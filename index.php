<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الاختراق المشفرة | كَهْلان فتحي</title>
    <style>
        /* استدعاء خطوط قوية من جوجل */
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@700;900&display=swap');

        :root {
            --neon-cyan: #00d4ff;
            --neon-green: #00ff87;
            --warning-red: #ff003c;
            --main-font: 'Cairo', sans-serif;
        }

        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background: #000;
            font-family: var(--main-font);
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* خلفية الفيديو المتحركة (سيبرانية) */
        .bg-video {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            object-fit: cover;
            opacity: 0.4;
            filter: hue-rotate(180deg); /* لتغيير لون الأكواد للأزرق السيبراني */
        }

        /* الحاوية الرئيسية (التصميم الزجاجي الفخم) */
        .terminal-box {
            background: rgba(0, 10, 20, 0.85);
            border: 2px solid var(--neon-cyan);
            border-radius: 15px;
            padding: 50px;
            text-align: center;
            box-shadow: 0 0 50px rgba(0, 212, 255, 0.4), inset 0 0 20px rgba(0, 212, 255, 0.2);
            backdrop-filter: blur(15px);
            max-width: 800px;
            width: 90%;
            position: relative;
        }

        .header-tag {
            position: absolute;
            top: -15px;
            right: 30px;
            background: var(--neon-cyan);
            color: #000;
            padding: 2px 15px;
            font-size: 14px;
            font-weight: 900;
            border-radius: 5px;
        }

        h1 {
            font-size: 3rem; /* خط كبير جداً */
            font-weight: 900;
            color: #fff;
            margin-bottom: 10px;
            text-shadow: 0 0 15px var(--neon-cyan);
            letter-spacing: 1px;
        }

        .sub-title {
            color: var(--neon-cyan);
            font-size: 1.5rem;
            margin-bottom: 30px;
            font-weight: 700;
            border-bottom: 2px solid rgba(0, 212, 255, 0.3);
            display: inline-block;
            padding-bottom: 10px;
        }

        .credits {
            font-size: 1.2rem;
            color: #e0e0e0;
            margin-bottom: 40px;
            line-height: 2;
        }

        .highlight-name {
            color: var(--neon-green);
            font-size: 1.6rem;
            text-decoration: underline;
        }

        /* تصميم الأزرار الفخمة */
        .btn-container {
            display: flex;
            gap: 25px;
            justify-content: center;
            margin-top: 20px;
        }

        .btn {
            padding: 15px 40px;
            font-size: 1.3rem;
            font-weight: 900;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.4s;
            text-transform: uppercase;
            border: 2px solid transparent;
        }

        .btn-login {
            background: transparent;
            color: var(--neon-cyan);
            border-color: var(--neon-cyan);
        }

        .btn-login:hover {
            background: var(--neon-cyan);
            color: #000;
            box-shadow: 0 0 30px var(--neon-cyan);
        }

        .btn-register {
            background: transparent;
            color: var(--neon-green);
            border-color: var(--neon-green);
        }

        .btn-register:hover {
            background: var(--neon-green);
            color: #000;
            box-shadow: 0 0 30px var(--neon-green);
        }

        /* التحذير الاستخباراتي الواضح */
        .warning-footer {
            margin-top: 40px;
            color: var(--warning-red);
            font-size: 1.1rem;
            font-weight: 900;
            border: 1px solid var(--warning-red);
            padding: 10px;
            background: rgba(255, 0, 60, 0.1);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { opacity: 0.7; }
            50% { opacity: 1; text-shadow: 0 0 15px var(--warning-red); }
            100% { opacity: 0.7; }
        }
    </style>
</head>
<body>

    <img class="bg-video" src="https://i.giphy.com/media/v1.Y2lkPTc5MGI3NjExNHJqZ3R5N3Z5Z3R5N3Z5Z3R5N3Z5Z3R5N3Z5Z3R5N3Z5JmVwPXYxX2ludGVybmFsX2dpZl9ieV9iZW5kZXImY3Q9Zw/3o7TKMGpxvfVlYI08/giphy.gif">

    <div class="terminal-box">
        <div class="header-tag">CRYPTO-PROTOCOL // ACTIVE</div>
        
        <h1>مرحباً بك في نظام التكليف الأول</h1>
        <div class="sub-title">موضوع التكليف: فحص الاختراق (Penetration Testing)</div>

        <div class="credits">
            تحت إشراف المهندس القدير: <span style="color:var(--neon-cyan)">محسن النقيب</span><br>
          تم تطويرة : <span class="highlight-name">كَهْلان فتحي عثمان</span>
        </div>

        <div class="btn-container">
            <a href="login.php" class="btn btn-login">دخول النظام</a>
            <a href="register.php" class="btn btn-register">إنشاء حساب جديد</a>
        </div>

        <div class="warning-footer">
            ⚠️ [ تـحـذيـر إستـخـبـاراتـي ]: جميع المحاولات يتم رصدها وتسجيلها برمجياً. يعد الـوصـول غـيـر الـمـصـرح بـه يـعـرضـك لـلـمـلاحـقـة الـقـانـونـيـة
        </div>
    </div>

</body>
</html>
