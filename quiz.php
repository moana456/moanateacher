<?php
session_start();
require_once 'db.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$test_type = isset($_GET['test']) ? $_GET['test'] : '';

// --- ส่วนของการประมวลผลเมื่อผู้ใช้ส่งคำตอบ ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $submitted_test_type = $_POST['test_type'];
    $answers = $_POST['answers'];

    // ดึงคำตอบที่ถูกต้องจากฐานข้อมูล
    $sql = "SELECT id, correct_answer FROM quiz_questions WHERE test_type = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $submitted_test_type);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $correct_answers = [];
    while($row = $result->fetch_assoc()) {
        $correct_answers[$row['id']] = $row['correct_answer'];
    }

    // ตรวจคำตอบและนับคะแนน
    $score = 0;
    foreach ($answers as $question_id => $user_answer) {
        if (isset($correct_answers[$question_id]) && $correct_answers[$question_id] == $user_answer) {
            $score++;
        }
    }

    $total_questions = count($correct_answers);
    $percentage_score = ($total_questions > 0) ? round(($score / $total_questions) * 100) : 0;
    
    // อัปเดตคะแนนลงในตาราง user_progress
    $score_column = $submitted_test_type . "_score";
    $update_sql = "UPDATE user_progress SET $score_column = ? WHERE user_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("di", $percentage_score, $user_id);
    $update_stmt->execute();

    // หากเป็นการสอบ Final และผ่าน จะปลดล็อก Certificate
    if ($submitted_test_type == 'final_test' && $percentage_score >= 50) {
        $cert_sql = "UPDATE user_progress SET certificate_unlocked = 1 WHERE user_id = ?";
        $cert_stmt = $conn->prepare($cert_sql);
        $cert_stmt->bind_param("i", $user_id);
        $cert_stmt->execute();
    }

    // กลับไปหน้าบทเรียน
    header("Location: lesson.php");
    exit();
}


// --- ส่วนของการแสดงคำถาม ---
if (empty($test_type)) {
    die("ไม่พบประเภทของแบบทดสอบ");
}

$sql = "SELECT * FROM quiz_questions WHERE test_type = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $test_type);
$stmt->execute();
$questions = $stmt->get_result();

$test_title = ucfirst(str_replace('_', ' ', $test_type));

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบทดสอบ: <?php echo $test_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="main-container quiz-container">
        <form action="quiz.php" method="post" class="quiz-form">
            <h1>แบบทดสอบ: <?php echo $test_title; ?></h1>
            <input type="hidden" name="test_type" value="<?php echo $test_type; ?>">

            <?php if ($questions->num_rows > 0): ?>
                <?php $q_num = 1; while($q = $questions->fetch_assoc()): ?>
                    <div class="question-block">
                        <h4><?php echo $q_num++; ?>. <?php echo htmlspecialchars($q['question_text']); ?></h4>
                        <div class="options">
                            <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="a" required> <?php echo htmlspecialchars($q['option_a']); ?></label>
                            <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="b"> <?php echo htmlspecialchars($q['option_b']); ?></label>
                            <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="c"> <?php echo htmlspecialchars($q['option_c']); ?></label>
                            <label><input type="radio" name="answers[<?php echo $q['id']; ?>]" value="d"> <?php echo htmlspecialchars($q['option_d']); ?></label>
                        </div>
                    </div>
                <?php endwhile; ?>
                <button type="submit" class="lesson-button submit-quiz">ส่งคำตอบ</button>
            <?php else: ?>
                <p>ไม่พบคำถามสำหรับแบบทดสอบนี้</p>
                <a href="lesson.php">กลับสู่หน้าบทเรียน</a>
            <?php endif; ?>
        </form>
    </main>
</body>
</html>