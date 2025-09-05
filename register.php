<?php
// register.php
require_once 'db.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $title_name = $_POST['title_name'];
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $phone = $_POST['phone'];
    
    // ตรวจสอบว่ามี username นี้ในระบบแล้วหรือยัง
    $check_sql = "SELECT id FROM users WHERE username = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("s", $username);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $message = '<div class="error">Username นี้มีผู้ใช้งานแล้ว!</div>';
    } else {
        // เข้ารหัสผ่านแบบ MD5
        $hashed_password = md5($password);
        
        // กำหนด status เป็น 3 (student) สำหรับผู้ที่สมัครใหม่
        $status = 3;

        // เตรียม SQL Statement เพื่อป้องกัน SQL Injection
        $sql = "INSERT INTO users (username, password, title_name, name, surname, phone, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $username, $hashed_password, $title_name, $name, $surname, $phone, $status);

        if ($stmt->execute()) {
            $message = '<div class="success">สมัครสมาชิกสำเร็จ! <a href="login.php">ไปหน้าล็อกอิน</a></div>';
        } else {
            $message = '<div class="error">เกิดข้อผิดพลาด: ' . $stmt->error . '</div>';
        }
        $stmt->close();
    }
    $stmt_check->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - Com-Teacher</title> 
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-register-body">
    <div class="form-container">
        <form action="register.php" method="post" class="form-box">
            <h2 class="form-title">
                <i class="fa-solid fa-star"></i>
                สมัครสมาชิก
            </h2>
            <?php echo $message; ?>
            
            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-venus-mars"></i>
                 <select name="title_name" required>
                    <option value="" disabled selected>-- เลือกคำนำหน้าชื่อ --</option>
                    <option value="นาย">นาย</option>
                    <option value="นาง">นาง</option>
                    <option value="นางสาว">นางสาว</option>
                    <option value="เด็กชาย">เด็กชาย</option>
                    <option value="เด็กหญิง">เด็กหญิง</option>
                </select>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-pen"></i>
                <input type="text" name="name" placeholder="ชื่อจริง" required>
            </div>
             <div class="input-group">
                <i class="fa-solid fa-pen-nib"></i>
                <input type="text" name="surname" placeholder="นามสกุล" required>
            </div>
             <div class="input-group">
                <i class="fa-solid fa-phone"></i>
                <input type="tel" name="phone" placeholder="เบอร์โทรศัพท์">
            </div>

            <button type="submit" class="form-button">ลงทะเบียน</button>
            <p class="form-link">มีบัญชีอยู่แล้ว? <a href="login.php">กลับไปล็อกอิน</a></p>
        </form>
    </div>
</body>
</html>