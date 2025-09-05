<?php
// db.php

$host = 'localhost';     // หรือ 127.0.0.1
$user = 'root';          // ชื่อผู้ใช้ของ MySQL (ค่าเริ่มต้นคือ root)
$pass = '';              // รหัสผ่านของ MySQL (ค่าเริ่มต้นคือว่าง)
$db_name = 'com_teacher'; // ชื่อฐานข้อมูลที่เราสร้าง

// สร้างการเชื่อมต่อ
$conn = new mysqli($host, $user, $pass, $db_name);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่า Character Set เป็น utf8mb4 เพื่อรองรับภาษาไทย
$conn->set_charset("utf8mb4");

?>