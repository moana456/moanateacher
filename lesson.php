<?php
session_start();
require_once 'db.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];

// --- ตรวจสอบและดึงข้อมูลความคืบหน้าของผู้ใช้ ---
$stmt = $conn->prepare("SELECT * FROM user_progress WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$progress = $result->fetch_assoc();

// ถ้ายังไม่มีข้อมูล progress ให้สร้างขึ้นมาใหม่
if (!$progress) {
    $conn->query("INSERT INTO user_progress (user_id) VALUES ($user_id)");
    // ดึงข้อมูลอีกครั้ง
    $stmt->execute();
    $result = $stmt->get_result();
    $progress = $result->fetch_assoc();
}
$stmt->close();

// --- กำหนดเงื่อนไขการเข้าถึงบทเรียน ---
$pass_score = 50;
$can_access_pretest = true;
$can_access_ch1 = $progress['pretest_score'] !== null;
$can_access_test1 = $can_access_ch1;

$can_access_ch2 = $progress['posttest1_score'] >= $pass_score;
$can_access_test2 = $can_access_ch2;

$can_access_ch3 = $progress['posttest2_score'] >= $pass_score;
$can_access_test3 = $can_access_ch3;

$can_access_final_test = $progress['posttest3_score'] >= $pass_score;
$can_get_certificate = $progress['final_test_score'] >= $pass_score;

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บทเรียน - Com-Teacher</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; // เรียกใช้ Navbar ?>

    <header class="hero">
        <div class="hero-content">
            <h1>บทเรียน: ครูคอมพิวเตอร์มืออาชีพ</h1>
            <p>เรียนรู้และทำแบบทดสอบเพื่อปลดล็อกบทเรียนต่อไป</p>
        </div>
    </header>

    <main class="main-container">
        <div class="lesson-stepper">

            <div class="step <?php echo ($can_access_pretest) ? 'active' : 'locked'; ?>">
                <div class="step-icon"><i class="fa-solid fa-clipboard-question"></i></div>
                <div class="step-content">
                    <h4>แบบทดสอบก่อนเรียน (Pre-test)</h4>
                    <p>วัดความรู้พื้นฐานก่อนเริ่มต้นบทเรียน (30 ข้อ)</p>
                    <?php if ($progress['pretest_score'] !== null): ?>
                        <span class="score-badge complete">ทำแล้ว! คะแนน: <?php echo $progress['pretest_score']; ?>%</span>
                    <?php elseif ($can_access_pretest): ?>
                        <a href="quiz.php?test=pretest" class="lesson-button">เริ่มทำแบบทดสอบ</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="step <?php echo ($can_access_ch1) ? 'active' : 'locked'; ?>">
                <div class="step-icon"><i class="fa-solid fa-users-rays"></i></div>
                <div class="step-content">
                    <h4>บทที่ 1: การเรียนรู้เชิงรุก (Active Learning)</h4>
                    <p>เรียนรู้เกี่ยวกับความสำคัญและกิจกรรมของ Active Learning</p>
                    <?php if($can_access_ch1): ?>
                        <a href="view_chapter.php?ch=1" class="lesson-button view-content-btn">อ่านเนื้อหาบทที่ 1</a>
                    <?php endif; ?>
                </div>
            </div>
             <div class="step <?php echo ($can_access_test1) ? 'active' : 'locked'; ?>">
                <div class="step-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                <div class="step-content">
                    <h4>แบบทดสอบท้ายบทที่ 1 (4 ข้อ)</h4>
                    <p>ผ่าน 50% เพื่อปลดล็อกบทต่อไป</p>
                     <?php if ($progress['posttest1_score'] !== null): ?>
                        <span class="score-badge <?php echo $progress['posttest1_score'] >= $pass_score ? 'complete' : 'fail'; ?>">
                            ทำแล้ว! คะแนน: <?php echo $progress['posttest1_score']; ?>%
                        </span>
                    <?php elseif ($can_access_test1): ?>
                        <a href="quiz.php?test=posttest1" class="lesson-button">เริ่มทำแบบทดสอบ</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="step <?php echo ($can_access_ch2) ? 'active' : 'locked'; ?>">
                 <div class="step-icon"><i class="fa-solid fa-layer-group"></i></div>
                <div class="step-content">
                    <h4>บทที่ 2: การเรียนรู้แบบผสมผสาน (Blended Learning)</h4>
                    <p>เทคนิคการใช้เทคโนโลยีผสมผสานกับการเรียนในห้อง</p>
                    <?php if($can_access_ch2): ?>
                        <a href="view_chapter.php?ch=2" class="lesson-button view-content-btn">อ่านเนื้อหาบทที่ 2</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="step <?php echo ($can_access_test2) ? 'active' : 'locked'; ?>">
                <div class="step-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                <div class="step-content">
                    <h4>แบบทดสอบท้ายบทที่ 2 (4 ข้อ)</h4>
                    <p>ผ่าน 50% เพื่อปลดล็อกบทต่อไป</p>
                    <?php if ($progress['posttest2_score'] !== null): ?>
                         <span class="score-badge <?php echo $progress['posttest2_score'] >= $pass_score ? 'complete' : 'fail'; ?>">
                            ทำแล้ว! คะแนน: <?php echo $progress['posttest2_score']; ?>%
                        </span>
                    <?php elseif ($can_access_test2): ?>
                        <a href="quiz.php?test=posttest2" class="lesson-button">เริ่มทำแบบทดสอบ</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="step <?php echo ($can_access_ch3) ? 'active' : 'locked'; ?>">
                <div class="step-icon"><i class="fa-solid fa-drafting-compass"></i></div>
                <div class="step-content">
                    <h4>บทที่ 3: การออกแบบกิจกรรมการเรียนรู้ที่ผสมผสาน Active Learning กับ Blended Learning</h4>
                    <p>การนำทั้งสองแนวคิดมาประยุกต์ใช้ในการออกแบบกิจกรรม</p>
                     <?php if($can_access_ch3): ?>
                        <a href="view_chapter.php?ch=3" class="lesson-button view-content-btn">อ่านเนื้อหาบทที่ 3</a>
                    <?php endif; ?>
                </div>
            </div>
             <div class="step <?php echo ($can_access_test3) ? 'active' : 'locked'; ?>">
                <div class="step-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                <div class="step-content">
                    <h4>แบบทดสอบท้ายบทที่ 3 (4 ข้อ)</h4>
                    <p>ทำแบบทดสอบเพื่อเข้าสู่การทดสอบหลังเรียนรวม</p>
                     <?php if ($progress['posttest3_score'] !== null): ?>
                         <span class="score-badge <?php echo $progress['posttest3_score'] >= $pass_score ? 'complete' : 'fail'; ?>">
                            ทำแล้ว! คะแนน: <?php echo $progress['posttest3_score']; ?>%
                        </span>
                    <?php elseif ($can_access_test3): ?>
                        <a href="quiz.php?test=posttest3" class="lesson-button">เริ่มทำแบบทดสอบ</a>
                    <?php endif; ?>
                </div>
            </div>


            <div class="step <?php echo ($can_access_final_test) ? 'active' : 'locked'; ?>">
                <div class="step-icon"><i class="fa-solid fa-flag-checkered"></i></div>
                <div class="step-content">
                    <h4>แบบทดสอบหลังเรียน (Final Test) (30 ข้อ)</h4>
                    <p>ทดสอบความรู้ทั้งหมด ผ่าน 50% เพื่อรับเกียรติบัตร</p>
                    <?php if ($progress['final_test_score'] !== null): ?>
                        <span class="score-badge <?php echo $progress['final_test_score'] >= $pass_score ? 'complete' : 'fail'; ?>">
                            ทำแล้ว! คะแนน: <?php echo $progress['final_test_score']; ?>%
                        </span>
                    <?php elseif ($can_access_final_test): ?>
                        <a href="quiz.php?test=final_test" class="lesson-button">เริ่มทำแบบทดสอบ</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="step <?php echo ($can_get_certificate) ? 'active' : 'locked'; ?>">
                <div class="step-icon"><i class="fa-solid fa-award"></i></div>
                <div class="step-content">
                    <h4>รับเกียรติบัตร</h4>
                    <p>ยินดีด้วย! คุณผ่านการทดสอบทั้งหมดแล้ว</p>
                    <?php if ($can_get_certificate): ?>
                        <a href="certificate.php" target="_blank" class="lesson-button certificate-button">
                            <i class="fa-solid fa-print"></i> ดูและพิมพ์เกียรติบัตร
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
    
    <?php include 'footer.php'; // เรียกใช้ Footer ?>
</body>
</html>