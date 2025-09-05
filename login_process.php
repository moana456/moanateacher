<?php
// เปิดการแสดงผล Error เพื่อการตรวจสอบ
ini_set('display_errors', 1);
error_reporting(E_ALL);

// เริ่ม session
session_start();

// ถ้าล็อกอินอยู่แล้ว ให้ไปหน้า dashboard เลย
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}

// เรียกใช้ไฟล์ config
require_once "config.php";

// ตรวจสอบว่าข้อมูลถูกส่งมาแบบ POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // ใช้ MD5 ในการตรวจสอบรหัสผ่าน (ตามที่กำหนดในฐานข้อมูล)
    // คำเตือน: ไม่แนะนำให้ใช้ MD5 ในการใช้งานจริง
    $md5_password = md5($password);

    // เตรียมคำสั่ง SQL เพื่อดึงข้อมูลผู้ใช้ทั้งหมดที่ต้องการ
    $sql = "SELECT id, username, password, title_name, name, surname, status FROM users WHERE username = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $param_username);
        $param_username = $username;

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {
                // ผูกผลลัพธ์กับตัวแปร
                mysqli_stmt_bind_result($stmt, $id, $username_db, $password_db, $title_name, $name, $surname, $status);
                
                if (mysqli_stmt_fetch($stmt)) {
                    // ตรวจสอบรหัสผ่านที่เข้ารหัสแบบ MD5
                    if ($password_db === $md5_password) {
                        // รหัสผ่านถูกต้อง, เริ่ม session ใหม่
                        session_start();

                        // **เก็บข้อมูลที่จำเป็นทั้งหมดลงใน session**
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["username"] = $username_db;
                        $_SESSION["title_name"] = $title_name;
                        $_SESSION["name"] = $name;
                        $_SESSION["surname"] = $surname;
                        $_SESSION["status"] = $status;

                        // **ส่งไปยังหน้า dashboard.php**
                        header("location: dashboard.php");
                        exit;
                    } else {
                        // รหัสผ่านไม่ถูกต้อง
                        header("location: login.php?error=invalid_credentials");
                        exit;
                    }
                }
            } else {
                // ไม่พบชื่อผู้ใช้
                header("location: login.php?error=invalid_credentials");
                exit;
            }
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>
