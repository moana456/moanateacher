<?php
// login.php
session_start();
require_once 'db.php';
$message = '';

// ถ้าล็อกอินอยู่แล้ว ให้ redirect ไป dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // เข้ารหัสผ่านที่รับมาเพื่อเปรียบเทียบ
    $hashed_password = md5($password);
    
    $sql = "SELECT id, username, status, title_name, name, surname FROM users WHERE username = ? AND password = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $hashed_password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // สร้าง Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['fullname'] = $user['title_name'] . $user['name'] . ' ' . $user['surname'];
        $_SESSION['status'] = $user['status'];
        
        // ส่งไปหน้า dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        $message = '<div class="error">Username หรือ Password ไม่ถูกต้อง!</div>';
    }
    
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - Com-Teacher</title> 
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-register-body">
    <div class="form-container">
        <form action="login.php" method="post" class="form-box">
            <h2 class="form-title">
                <i class="fa-solid fa-heart"></i>
                เข้าสู่ระบบ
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

            <button type="submit" class="form-button">เข้าสู่ระบบ</button>
            <p class="form-link">ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิกที่นี่</a></p>
        </form>
    </div>
</body>
</html>