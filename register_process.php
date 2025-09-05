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
    <title>สมัครสมาชิก</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <form action="register.php" method="post" class="form-box">
            <h2>สมัครสมาชิก</h2>
            <?php echo $message; ?>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="title_name" required>
                <option value="">--เลือกคำนำหน้าชื่อ--</option>
                <option value="นาย">นาย</option>
                <option value="นาง">นาง</option>
                <option value="นางสาว">นางสาว</option>
                <option value="เด็กชาย">เด็กชาย</option>
                <option value="เด็กหญิง">เด็กหญิง</option>
            </select>
            <input type="text" name="name" placeholder="ชื่อจริง" required>
            <input type="text" name="surname" placeholder="นามสกุล" required>
            <input type="text" name="phone" placeholder="เบอร์โทรศัพท์">
            <button type="submit">สมัครสมาชิก</button>
            <p>มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
        </form>
    </div>
</body>
</html>