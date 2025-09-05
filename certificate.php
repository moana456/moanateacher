<?php
session_start();
require_once 'db.php';

// ตรวจสอบการล็อกอิน และการปลดล็อก Certificate
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT certificate_unlocked FROM user_progress WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$progress = $result->fetch_assoc();

// ปิดการตรวจสอบชั่วคราวเพื่อให้เห็นดีไซน์ได้ง่าย (เมื่อใช้งานจริงให้ลบ comment ออก)
// if (!$progress || $progress['certificate_unlocked'] != 1) {
//     die("คุณยังไม่ผ่านเกณฑ์การได้รับเกียรติบัตร");
// }

// ตั้งค่าข้อมูลสำหรับแสดงผล
$learner_name = htmlspecialchars($_SESSION['fullname']);
$course_name = "วิชาครูคอมพิวเตอร์มืออาชีพ";
// ตั้งค่าโซนเวลาเป็นของไทย
date_default_timezone_set('Asia/Bangkok');
$issue_date = date("j F Y"); // รูปแบบ "5 August 2025"

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เกียรติบัตร - <?php echo $learner_name; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS เฉพาะหน้าเกียรติบัตร */
        @media print {
            body, .certificate-page-wrapper {
                margin: 0;
                padding: 0;
                box-shadow: none;
                background: #fff;
            }
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body class="certificate-body-wrapper">
    <div class="certificate-page-wrapper">
        <div class="certificate-container">
            
            <div class="certificate-header">
                <p class="cert-subtitle">CERTIFICATE OF COMPLETION</p>
                <h1 class="cert-title">เกียรติบัตร</h1>
            </div>

            <div class="certificate-body-content">
                <p class="cert-text">มอบให้ไว้เพื่อแสดงว่า</p>
                <p class="recipient-name"><?php echo $learner_name; ?></p>
                <p class="cert-text">ได้ผ่านการทดสอบหลักสูตร</p>
                <p class="course-name"><?php echo $course_name; ?></p>
            </div>

            <div class="certificate-footer">
                <div class="signature-block">
                    <p class="signature-name">( นางสาวกนกพรหม บัวพุทธ )</p>
                    <p class="signature-title">ผู้มอบเกียรติบัตร</p>
                </div>
                <div class="date-block">
                    <p class="date-text"><?php echo $issue_date; ?></p>
                    <p class="date-title">วันที่ออกเกียรติบัตร</p>
                </div>
            </div>

            <div class="certificate-seal">
                <i class="fa-solid fa-medal"></i>
                <span>Official Seal</span>
            </div>

        </div>
    </div>
    <button onclick="window.print()" class="print-button"><i class="fa-solid fa-print"></i> พิมพ์เกียรติบัตร</button>
</body>
</html>