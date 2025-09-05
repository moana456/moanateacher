<?php
// navbar.php
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="dashboard.php" class="nav-logo">Aom-Teacher</a>
        <ul class="nav-menu">
            <li><a href="dashboard.php">หน้าหลัก (Dashboard)</a></li>
            <li><a href="lesson.php">บทเรียน</a></li>
            <li class="user-menu">
                <a href="#"><i class="fa-solid fa-circle-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></a>
            </li>
            <li><a href="logout.php" class="nav-button">ออกจากระบบ</a></li>
        </ul>
    </div>
</nav>