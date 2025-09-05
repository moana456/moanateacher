<?php
session_start();
require_once 'db.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// รับค่าบทเรียนจาก URL
$chapter_id = isset($_GET['ch']) ? (int)$_GET['ch'] : 0;
$chapter_title = "ไม่พบเนื้อหา";
$chapter_content = "<p>กรุณาเลือกบทเรียนที่ถูกต้องจากหน้าหลัก</p>";

if ($chapter_id > 0) {
    // --- ดึงข้อมูลบทเรียนจากฐานข้อมูล ---
    $stmt = $conn->prepare("SELECT title, content FROM chapters WHERE chapter_number = ?");
    $stmt->bind_param("i", $chapter_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $chapter = $result->fetch_assoc();
        $chapter_title = htmlspecialchars($chapter['title']);
        // ไม่ต้องใช้ htmlspecialchars กับ content เพราะเราเก็บเป็น HTML อยู่แล้ว
        $chapter_content = $chapter['content']; 
    }
    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $chapter_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="main-container">
        <div class="content-section">
            <a href="lesson.php" class="back-to-lessons"><i class="fa-solid fa-arrow-left"></i> กลับไปหน้ารวมบทเรียน</a>
            <h2 class="chapter-title"><?php echo $chapter_title; ?></h2>
            <hr class="chapter-divider">
            <div class="chapter-content">
                <?php echo $chapter_content; ?>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>