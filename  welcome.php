<?php
// ==================================================
// เพิ่มส่วนนี้เพื่อเปิดการแสดงผล Error สำหรับการตรวจสอบ
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ==================================================

// เริ่ม session
session_start();

// ตรวจสอบว่าผู้ใช้ได้ล็อกอินหรือไม่, ถ้าไม่ ให้ส่งกลับไปหน้า login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// หากต้องการเชื่อมต่อฐานข้อมูลในหน้านี้ ก็สามารถเรียกใช้ config ได้
// require_once "config.php";
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            font-family: 'Sarabun', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(45deg, #2575fc, #6a11cb, #ec008c);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            color: #fff;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .welcome-container {
            background: rgba(255, 255, 255, 0.15);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            text-align: center;
        }

        .welcome-container h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }

        .welcome-container p {
            font-size: 1.2em;
            margin-bottom: 40px;
        }

        .logout-button {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            background: #fff;
            color: #ec008c;
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .logout-button:hover {
            background: #f0f0f0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="welcome-container">
        <!-- แสดงชื่อผู้ใช้จาก session อย่างปลอดภัย -->
        <h1>ยินดีต้อนรับ, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
        <p>คุณได้เข้าสู่ระบบเรียบร้อยแล้ว</p>
        <a href="logout.php" class="logout-button">ออกจากระบบ</a>
    </div>

</body>
</html>
