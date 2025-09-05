<?php
/*
 * config.php
 * ไฟล์สำหรับตั้งค่าการเชื่อมต่อฐานข้อมูลสำหรับเซิร์ฟเวอร์ Amazon
 */

// กำหนดค่าการเชื่อมต่อฐานข้อมูล
define('DB_SERVER', 'localhost'); // <-- ยังคงเป็น 'localhost' เพราะเว็บแอปกับฐานข้อมูลอยู่บนเซิร์ฟเวอร์เดียวกัน
define('DB_USERNAME', 'webuser'); // <-- **เปลี่ยน** จาก 'root' เป็น 'webuser' ที่เราสร้างไว้
define('DB_PASSWORD', '12345678'); // <-- **ใส่รหัสผ่าน** ที่คุณตั้งไว้สำหรับ 'webuser'
define('DB_NAME', 'com_teacher_db'); // <-- **เปลี่ยน** เป็นชื่อฐานข้อมูลบนเซิร์ฟเวอร์

// พยายามเชื่อมต่อกับฐานข้อมูล MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// ตั้งค่า character set เป็น utf8mb4 เพื่อรองรับภาษาไทย
mysqli_set_charset($link, "utf8mb4");

// ตรวจสอบการเชื่อมต่อ
if($link === false){
    die("ERROR: ไม่สามารถเชื่อมต่อฐานข้อมูลได้ " . mysqli_connect_error());
}
?>