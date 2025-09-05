<?php
// dashboard.php
session_start();

// ตรวจสอบว่ามีการล็อกอินหรือยัง ถ้ายังให้กลับไปหน้า login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ดึงข้อมูลจาก Session มาใช้งาน
$status = $_SESSION['status'];
$fullname = htmlspecialchars($_SESSION['fullname']);
$username = htmlspecialchars($_SESSION['username']);

$role = '';
$color_class = '';
switch ($status) {
    case 1:
        $role = "ผู้ดูแลระบบ (Admin)";
        $color_class = 'admin-role';
        break;
    case 2:
        $role = "ครู (Teacher)";
        $color_class = 'teacher-role';
        break;
    case 3:
        $role = "นักเรียน (Student)";
        $color_class = 'student-role';
        break;
    default:
        $role = "ไม่ระบุสถานะ";
        break;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Com-Teacher</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <header class="hero">
        <div class="hero-content">
            <h1>ยินดีต้อนรับ, <?php echo $fullname; ?>!</h1>
            <p>คุณเข้าสู่ระบบในฐานะ: <span class="role <?php echo $color_class; ?>"><?php echo $role; ?></span></p>
        </div>
    </header>

    <main class="main-container">

        <section class="content-section dashboard-panel">
            <h3><i class="fa-solid fa-table-columns"></i> แผงควบคุมของคุณ</h3>
            <?php if ($status == 1): // Admin ?>
                <p>คุณสามารถเข้าถึงเครื่องมือจัดการทั้งหมดของระบบได้ เช่น จัดการผู้ใช้งาน, ดูรายงานทั้งหมด ฯลฯ</p>
            <?php elseif ($status == 2): // Teacher ?>
                <p>คุณสามารถจัดการข้อมูลนักเรียนในชั้นเรียน, ตรวจการบ้าน, และให้คะแนนได้</p>
            <?php else: // Student ?>
                <p>คุณสามารถตรวจสอบผลการเรียนของคุณได้ที่นี่</p>
            <?php endif; ?>
            
            <a href="lesson.php" class="lesson-button">
                <i class="fa-solid fa-play"></i> เข้าสู่บทเรียน
            </a>
        </section>

        <section class="content-section">
            <div class="section-flex">
                <div class="text-content">
                    <h2><i class="fa-solid fa-book-open"></i> Course Description</h2>
                    <p>รายวิชานี้จะเน้นการศึกษาวิธีการเรียนรู้ที่ทันสมัย โดยมุ่งเน้นที่สองแนวทางการเรียนรู้ที่สำคัญ ได้แก่ การเรียนรู้เชิงรุก (Active Learning) และ การเรียนรู้แบบผสมผสาน (Blended Learning)...</p>
                </div>
                <div class="image-content">
                    <img src="https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="ภาพประกอบคอร์สเรียน">
                </div>
            </div>
        </section>

        <section class="content-section">
            <h2><i class="fa-solid fa-graduation-cap"></i> สาระการเรียนรู้</h2>
            <div class="cards-container-horizontal"> 
                <div class="course-card-h">
                    <i class="fa-solid fa-users-rays card-icon"></i>
                    <div class="card-text-content">
                        <h4>บทที่ 1: การเรียนรู้เชิงรุก (Active Learning)</h4>
                        <p>การเรียนรู้เชิงรุกเป็นกระบวนการที่นักเรียนมีบทบาทสำคัญในการเรียนรู้ โดยมีการเรียนรู้ผ่านการทำกิจกรรมที่ส่งเสริมการคิดและการปฏิบัติ...</p>
                    </div>
                </div>
                <div class="course-card-h">
                    <i class="fa-solid fa-layer-group card-icon"></i>
                    <div class="card-text-content">
                        <h4>บทที่ 2: การเรียนรู้แบบผสมผสาน (Blended Learning)</h4>
                        <p>การเรียนรู้แบบผสมผสานคือการนำการเรียนรู้ในรูปแบบดั้งเดิม (การเรียนในห้องเรียน) มาผสมผสานกับการเรียนรู้ผ่านเทคโนโลยี...</p>
                    </div>
                </div>
                <div class="course-card-h">
                    <i class="fa-solid fa-drafting-compass card-icon"></i>
                    <div class="card-text-content">
                        <h4>บทที่ 3: การออกแบบกิจกรรมการเรียนรู้</h4>
                        <p>การออกแบบกิจกรรมการเรียนรู้ที่ผสมผสาน Active Learning กับ Blended Learning มีเป้าหมายเพื่อให้ผู้เรียนสามารถพัฒนาทักษะในหลายด้าน...</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="content-section">
            <h2><i class="fa-solid fa-list-check"></i> คำแนะนำขั้นตอนการเรียน</h2>
            <ol class="steps-list">
                <li><span>1</span> ลงทะเบียนเรียน</li>
                <li><span>2</span> เข้าสู่ระบบ</li>
                <li><span>3</span> ศึกษาคำแนะนำการเรียน</li>
                <li><span>4</span> ศึกษาวัตถุประสงค์การเรียนรู้</li>
                <li><span>5</span> ทำแบบทดสอบก่อนเรียน</li>
                <li><span>6</span> ศึกษาสาระการเรียนรู้</li>
                <li><span>7</span> ทำกิจกรรมระหว่างเรียน</li>
                <li><span>8</span> ทำแบบทดสอบหลังเรียน</li> 
            </ol>
        </section>

    </main>

    <?php include 'footer.php'; ?>

</body>
</html>