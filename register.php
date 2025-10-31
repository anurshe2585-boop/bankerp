<?php
ob_start();
session_start();

include_once 'db.php'; // Database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emp_id = $_POST['emp_id'];
    $emp_name = $_POST['emp_name'];
    $emp_joining_date = $_POST['emp_joining_date'];
    $emp_branch = $_POST['emp_branch'];
    $emp_post = $_POST['emp_post'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Handle photo upload
    if (isset($_FILES['emp_photo']) && $_FILES['emp_photo']['error'] == 0) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["emp_photo"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        move_uploaded_file($_FILES["emp_photo"]["tmp_name"], $targetFilePath);
        $emp_photo = $targetFilePath;
    } else {
        $emp_photo = null;
    }
// Check if employee ID or email already exists
$checkStmt = $conn->prepare("SELECT emp_id FROM employee_master WHERE emp_id=? OR email=?");
$checkStmt->bind_param("ss", $emp_id, $email);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    $error = "Employee ID or Email already exists!";
} else {
    $stmt = $conn->prepare("INSERT INTO employee_master(emp_id, emp_name, emp_joining_date, emp_branch, emp_post, email, contact, emp_photo, password) VALUES (?,?,?,?,?,?,?,?,?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sssssssss", 
        $emp_id, 
        $emp_name, 
        $emp_joining_date, 
        $emp_branch, 
        $emp_post, 
        $email, 
        $contact, 
        $emp_photo, 
        $password
    );

    if ($stmt->execute()) {
        $_SESSION['registration_success'] = "Employee registered successfully! Please log in.";
        header("Location: login.php");
        exit();
    } else {
        $error = "Failed to register employee: " . $stmt->error;
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Registration</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body { background: linear-gradient(135deg, #2980b9, #6dd5fa);; display:flex; justify-content:center; align-items:flex-start; padding-top:80px; min-height:100vh;}
.container {background:#fff; padding:40px 30px; border-radius:10px; box-shadow:0 10px 25px rgba(0,0,0,0.1); width:100%; max-width:500px; position: relative;}
.register-form h2 {text-align:center; margin-bottom:30px; color:#333;}
.form-group {margin-bottom:20px;}
.form-group label {display:block; margin-bottom:8px; font-weight:600; color:#444;}
.form-group input {width:100%; padding:12px 15px; border:1px solid #ccc; border-radius:6px; font-size:16px; transition:border 0.3s;}
.form-group input:focus {border-color:#0066cc; outline:none;}
button[type="submit"] {margin:10px 0; width:100%; padding:14px; border:none; background:#0066cc; color:white; font-size:16px; font-weight:bold; border-radius:6px; cursor:pointer; transition:background 0.3s;}
button[type="submit"]:hover {background:#004999;}
.success {color:green; margin-bottom:15px; text-align:center;}
.error {color:red; margin-bottom:15px; text-align:center;}
/* Header */
    
    .header {
  text-align: center;
  position: fixed;
  left: 0;
  right: 0;
  top: 0;
  height: 60px;
  background-color: #ffffff;
  display: flex;
  justify-content: center; /* Center content horizontally */
  align-items: center;      /* Center content vertically */
  padding: 0 30px;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  z-index: 10;
}
    .bank-name {
      font-size: 1.4em;
      font-weight: bold;
      color: #002f5f;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .form-group select {
  width: 100%;
  padding: 12px 15px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 16px;
  transition: border 0.3s;
  background-color: #fff;
}
.form-group select:focus {
  border-color: #0066cc;
  outline: none;
}
.bank-logo {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #004080;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .bank-logo:hover {
      transform: scale(1.08);
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

</style>
</head>
<body>
    <div class="header">
   <div class="bank-name">
    <img src="uploads/logo1.jpg" alt="Bank Logo" class="bank-logo">
     The Shivsamarth Multi. Co. Op. Credit Soc. Ltd Talmawale
    </div>
  </div>

<div class="container">
    <form class="register-form" method="POST" enctype="multipart/form-data">
        <h2>Employee Registration</h2>

        <?php if(!empty($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>

        <div class="form-group">
            <label for="emp_id">Employee ID</label>
            <input type="text" id="emp_id" name="emp_id" required>
        </div>

        <div class="form-group">
            <label for="emp_name">Full Name</label>
            <input type="text" id="emp_name" name="emp_name" required>
        </div>

        <div class="form-group">
            <label for="emp_joining_date">Joining Date</label>
            <input type="date" id="emp_joining_date" name="emp_joining_date" required>
        </div>

        <div class="form-group">
    <label for="emp_branch">Branch</label>
    <select id="emp_branch" name="emp_branch" required>
        <option value="">-- Select Branch --</option>
        <?php
        // Fetch branch names from branch_master table
        $branchQuery = "SELECT branch_name FROM branch_master ORDER BY branch_name ASC";
        $branchResult = $conn->query($branchQuery);

        if ($branchResult && $branchResult->num_rows > 0) {
            while ($row = $branchResult->fetch_assoc()) {
                echo "<option value='" . htmlspecialchars($row['branch_name']) . "'>" . htmlspecialchars($row['branch_name']) . "</option>";
            }
        } else {
            echo "<option value=''>No branches available</option>";
        }
        ?>
    </select>
</div>

        <div class="form-group">
            <label for="emp_post">Employee Post</label>
            <input type="text" id="emp_post" name="emp_post" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="contact">Contact Number</label>
            <input type="tel" id="contact" name="contact" required>
        </div>

        <div class="form-group">
            <label for="emp_photo">Employee Photo</label>
            <input type="file" id="emp_photo" name="emp_photo" accept="image/*">
        </div>

        <div class="form-group">
            <label for="password">Create Password</label>
            <div style="position:relative; display:inline-block;">
    <input id="password" name="password" type="password" autocomplete="current-password"
           style="padding-right:240px">
    <button id="togglePwd" type="button"
            aria-label="Show password"
            aria-pressed="false"
            style="position:absolute; right:4px; top:50%; transform:translateY(-50%);
                   border:none; background:transparent; padding:4px; cursor:pointer;">
      <!-- simple inline SVG eye -->
      <svg id="eyeIcon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
        <circle cx="12" cy="12" r="3"/>
      </svg>
    </button>
    </div>
        </div>

        <button type="submit">Register Employee</button>
        <div style="font-size: 1em; margin-top: 10px; color: #666; text-align: center;">
           <p>
           <b>Have an account?</b>
           <a href="login.php" style="text-decoration: none; color: #002f5f; margin-left: 5px;">
           <b>Login</b>
           </a>
           </p>
        </div>

    </form>
</div>
<script>
  const pwd = document.getElementById('password');
  const toggle = document.getElementById('togglePwd');
  const eyeIcon = document.getElementById('eyeIcon');

  toggle.addEventListener('click', () => {
    const isHidden = pwd.type === 'password';
    // toggle input type
    pwd.type = isHidden ? 'text' : 'password';

    // update accessible attributes
    toggle.setAttribute('aria-pressed', String(isHidden));
    toggle.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');

    // optionally change icon (simple: swap to a crossed-eye)
    if (isHidden) {
      eyeIcon.innerHTML = `
        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a18.9 18.9 0 0 1 3.11-4.11"/>
        <path d="M1 1l22 22" />`; // a quick visual change; replace with proper svg for production
    } else {
      eyeIcon.innerHTML = `
        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/>
        <circle cx="12" cy="12" r="3"/>
      `;
    }
  });
</script>
</body>
</html>
