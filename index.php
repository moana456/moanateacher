<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>บทเรียนออนไลน์ - Scholar</title>
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Kanit', sans-serif;
      background: linear-gradient(135deg, #f6a6ff, #d0a3ff); /* ไล่สีชมพูไปม่วง */
      color: #333;
      margin: 0;
      padding: 0;
    }
    .container {
      text-align: center;
      max-width: 1100px;
      margin-top: 60px;
    }
    .main-banner {
      background: linear-gradient(135deg, #ff66a3, #b48eff); /* ไล่สีชมพูม่วง */
      padding: 120px 0;
      color: white;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }
    .main-banner h1 {
      font-size: 3.5rem;
      font-weight: 600;
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
    }
    .btn-custom {
      background-color: #ff80b5;
      color: white;
      padding: 15px 50px;
      border-radius: 8px;
      font-size: 1rem;
      margin-top: 20px;
      text-decoration: none;
    }
    .btn-custom:hover {
      background-color: #ff66a3;
    }
    .description-section, .learning-modules, .steps-section {
      background: linear-gradient(135deg, #ffccff, #e1c9ff); /* สีชมพูม่วงที่อ่อนลง */
      padding: 40px;
      border-radius: 15px;
      margin-top: 40px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }
    .description-section h3, .learning-modules h3, .steps-section h3 {
      font-size: 2rem;
      color: #ff66a3;
      margin-bottom: 20px;
    }
    .module, .step {
      background-color: #f9e6ff; /* สีพื้นหลังของแต่ละขั้นตอน */
      padding: 20px;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 5px rgba(0, 0, 0, 0.05);
      display: flex;
      align-items: center;
    }
    .module img, .step img {
      width: 60px;
      height: 60px;
      margin-right: 20px;
      border-radius: 50%;
    }
    footer {
      background-color: #ff66a3;
      color: white;
      padding: 20px 0;
      text-align: center;
      width: 100%;
    }
    @media (max-width: 768px) {
      .main-banner h1 {
        font-size: 2rem;
      }
      .btn-custom {
        font-size: 1rem;
        padding: 12px 35px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <!-- Main Banner Section -->
    <section class="main-banner">
      <h1>📚ยินดีต้อนรับสู่บทเรียนออนไลน์👩🏻‍🏫</h1>
      <a href="register.php" class="btn-custom">สมัครเรียนฟรี</a>
      <a href="login.php" class="btn-custom">เข้าสู่ระบบ</a>
    </section>

    <!-- Course Description Section -->
    <section class="description-section">
      <h3>คอร์สเรียน</h3>
      <p>Active Learning คือ กระบวนการเรียนรู้ที่เน้นให้ผู้เรียนมีส่วนร่วมในกิจกรรมการเรียนรู้โดยตรงผ่านการลงมือปฏิบัติ คิดวิเคราะห์ อภิปราย และนำเสนอ มากกว่าการนั่งฟังบรรยายเพียงอย่างเดียว หัวใจสำคัญคือการเปลี่ยนบทบาทของผู้เรียนจาก "ผู้รับ" (Passive Receiver) เป็น "ผู้สร้าง" (Active Constructor) ความรู้</p>
      <p>Blended Learning หรือ การเรียนรู้แบบผสมผสาน เป็นการบูรณาการระหว่างการเรียนในห้องเรียนแบบดั้งเดิม (Face-to-Face) เข้ากับการใช้เทคโนโลยีดิจิทัลและสื่อออนไลน์ (Online Learning) เพื่อเพิ่มความยืดหยุ่นและประสิทธิภาพในการเรียนรู้ ผู้เรียนสามารถเรียนรู้เนื้อหาบางส่วนได้ด้วยตนเองผ่านแพลตฟอร์มออนไลน์ และใช้เวลาในชั้นเรียนเพื่อทำกิจกรรมส่งเสริมความเข้าใจในเชิงลึกร่วมกับผู้สอนและเพื่อนร่วมชั้น</p>
    </section>

    <!-- Learning Modules Section -->
    <section class="learning-modules">
      <h3>หน่วยการเรียนรู้</h3>

      <div class="module">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 1">
        <div>
          <h4>บทที่ 1: การเรียนรู้แบบ Active Learning</h4>
          <p>เรียนรู้เกี่ยวกับการมีส่วนร่วมของนักเรียนในการศึกษาค้นคว้าและทำกิจกรรมต่างๆ เพื่อเสริมสร้างการเรียนรู้</p>
        </div>
      </div>

      <div class="module">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 2">
        <div>
          <h4>บทที่ 2: การเรียนรู้แบบ Blended Learning</h4>
          <p>เรียนรู้เกี่ยวกับการผสมผสานการเรียนรู้ในห้องเรียนและการเรียนออนไลน์ ใช้เทคโนโลยีและการเรียนรู้ที่สะดวก</p>
        </div>
      </div>

      <div class="module">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 3">
        <div>
          <h4>บทที่ 3: การออกแบบกิจกรรมการเรียนรู้ที่ผสมผสาน Active Learning กับ Blended Learning</h4>
          <p>การออกแบบกิจกรรมการเรียนรู้ที่ผสมผสานระหว่าง Active Learning (การเรียนรู้เชิงรุก) และ Blended Learning (การเรียนรู้แบบผสมผสาน)</p>
        </div>
      </div>
    </section>

    <!-- Step-by-step Learning Instructions -->
    <section class="steps-section">
      <h3>ขั้นตอนการเรียน</h3>

      <div class="step">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 1">
        <div>
          <h5>1. ลงทะเบียนเรียน</h5>
          <p>สมัครสมาชิกเพื่อเข้าร่วมคอร์สเรียนฟรีและรับข้อมูลเพิ่มเติม</p>
        </div>
      </div>

      <div class="step">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 2">
        <div>
          <h5>2. เข้าสู่ระบบ</h5>
          <p>เข้าสู่ระบบด้วยบัญชีผู้ใช้ของคุณหลังจากการลงทะเบียนเสร็จสิ้น</p>
        </div>
      </div>

      <div class="step">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 3">
        <div>
          <h5>3. ศึกษาคำแนะนำการเรียน</h5>
          <p>ทำความเข้าใจกับวิธีการเรียนรู้ที่เราใช้ในคอร์สนี้</p>
        </div>
      </div>

      <div class="step">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 4">
        <div>
          <h5>4. ศึกษาวัตถุประสงค์การเรียนรู้</h5>
          <p>เข้าใจเป้าหมายและสิ่งที่คุณจะได้เรียนรู้จากคอร์สนี้</p>
        </div>
      </div>

      <div class="step">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 5">
        <div>
          <h5>5. ทำแบบทดสอบก่อนเรียน</h5>
          <p>ประเมินความรู้พื้นฐานของคุณก่อนเริ่มเรียนคอร์ส</p>
        </div>
      </div>

      <div class="step">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 6">
        <div>
          <h5>6. ศึกษาสาระการเรียนรู้</h5>
          <p>ศึกษาหลักสูตรและเนื้อหาของการเรียนในแต่ละบท</p>
        </div>
      </div>

      <div class="step">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 7">
        <div>
          <h5>7. ทำกิจกรรมระหว่างเรียน</h5>
          <p>ทำกิจกรรมที่เสริมการเรียนรู้ในแต่ละบทเรียน</p>
        </div>
      </div>

      <div class="step">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Step 8">
        <div>
          <h5>8. ทำแบบทดสอบหลังเรียน</h5>
          <p>ทดสอบความเข้าใจของคุณหลังจากเรียนจบคอร์ส</p>
        </div>
      </div>
    </section>
  </div>

  <!-- Footer Section -->
  <footer>
    <p>&copy; 2036 Scholar. พัฒนาเพื่อการศึกษา</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
