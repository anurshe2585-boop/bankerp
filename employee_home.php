<?php
session_start();
include_once "db.php";
if (!isset($_SESSION['emp_id']) ) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bank Employee Dashboard</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      display: flex;
      min-height: 100vh;
      background-color: #f2f5f9;
      color: #002f5f;
    }

    .main-content {
      margin-left: 220px;
      margin-top: 70px;
      padding: 40px 30px;
      flex: 1;
      transition: all 0.3s ease;
    }

    /* Header alignment (optional spacing if sidebar overlaps) */
    @media (max-width: 768px) {
      .main-content { margin-left: 0; padding: 20px; }
    }

    /* Top Title */
    .page-title {
      text-align: center;
      font-size: 1.8em;
      font-weight: bold;
      margin-bottom: 30px;
      color: #002f5f;
    }

    /* Button Section */
    .btn-container {
      display: flex;
      justify-content: center;
      gap: 25px;
      flex-wrap: wrap;
      margin-bottom: 50px;
    }

    .action-card {
      background: linear-gradient(135deg, #ffffff, #f7faff);
      border: 2px solid #002f5f;
      border-radius: 15px;
      width: 270px;
      height: 130px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2em;
      color: #002f5f;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.35s ease;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .action-card:hover {
      background: linear-gradient(135deg, #002f5f, #004a8b);
      color: #fff;
      transform: translateY(-5px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.15);
    }

    /* Notification Section */
    .notification-section {
      background: #fff;
      border-radius: 12px;
      max-width: 850px;
      margin: 0 auto;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: 0.3s;
    }

    .notification-header {
      background: linear-gradient(135deg, #002f5f, #004a8b);
      color: white;
      padding: 15px 20px;
      font-size: 1.3em;
      font-weight: 600;
      border-bottom: 2px solid #002f5f;
    }

    .notification-content {
      padding: 25px;
    }

    .notification-item {
      background-color: #f8faff;
      border: 1px solid #e0e6f0;
      border-radius: 8px;
      padding: 15px 18px;
      margin-bottom: 15px;
      font-size: 1em;
      color: #002f5f;
      line-height: 1.5em;
      transition: background 0.3s ease, transform 0.2s;
    }

    .notification-item:hover {
      background-color: #eaf2fc;
      transform: scale(1.01);
    }

    .no-data {
      text-align: center;
      color: gray;
      padding: 25px;
    }

  </style>
</head>
<body>

  <!-- Sidebar + Header -->
  <?php include_once 'employee_headsider.php'; ?>

  <!-- Main Content -->
  <div class="main-content">
    <!-- Page Title -->
     <h2>Welcome, <?php echo htmlspecialchars($_SESSION['emp_name']); ?> 👋</h2>
    <div class="page-title">🏦 Employee Dashboard</div>

    <!-- Buttons -->
    <div class="btn-container">
      <a href="employee_newbills.php" class="action-card">🧾 New Bill</a>
      <a href="employee_pastbills.php" class="action-card">📜 Past Bills</a>
    </div>

    <!-- Notifications -->
    <div class="notification-section">
      <div class="notification-header">🔔 Notifications</div>
      <div class="notification-content">

        <div class="notification-item">
          ✅ Your last bill (ID: 1023) has been approved by the manager.
        </div>

        <div class="notification-item">
          ⚠️ Bill (ID: 1045) was rejected. Please review and resubmit.
        </div>

        <div class="notification-item">
          🕒 Reminder: Submit this month’s new bills before the 25th.
        </div>

      </div>
    </div>
  </div>

  <!-- JS -->
  <script>
    const navItems = document.querySelectorAll('.nav-item');
    function navigate(section) {
      navItems.forEach(item => item.classList.remove('active'));
      const clicked = Array.from(navItems).find(item => item.textContent.toLowerCase().includes(section));
      if (clicked) clicked.classList.add('active');
    }
  </script>

</body>
</html>
