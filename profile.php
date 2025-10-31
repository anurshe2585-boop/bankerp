<?php
session_start();
include_once 'db.php'; // Your DB connection file

$empID = $_SESSION['emp_id'] ?? ''; // Assuming employee ID is stored in session

// Fetch existing employee details
if ($empID) {
    $stmt = $conn->prepare("SELECT * FROM employee_master WHERE emp_id = ?");
    $stmt->bind_param("s", $empID);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $branch = $_POST['branch'];
    $department = $_POST['department'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE employees SET name=?, email=?, phone=?, branch=?, department=?, password=? WHERE emp_id=?");
    $stmt->bind_param("sssssss", $name, $email, $phone, $branch, $department, $password, $empID);
    if ($stmt->execute()) {
        $success = "Profile updated successfully!";
    } else {
        $error = "Failed to update profile.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile - Employee</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body {background:#f4f7fa; display:flex; justify-content:center; align-items:flex-start; padding-top:80px; min-height:100vh;}

.container {
    background:#fff; padding:40px 30px; border-radius:10px; box-shadow:0 10px 25px rgba(0,0,0,0.1);
    width:100%; max-width:500px;
    min-height: auto; /* dynamic height based on content */
    position: relative;
}

.profile-form h2 {text-align:center; margin-bottom:30px; color:#333;}

.form-group {margin-bottom:20px;}
.form-group label {display:block; margin-bottom:8px; font-weight:600; color:#444;}
.form-group input {width:100%; padding:12px 15px; border:1px solid #ccc; border-radius:6px; font-size:16px; transition:border 0.3s;}
.form-group input:focus {border-color:#0066cc; outline:none;}

button[type="submit"] {margin:10px 0; width:100%; padding:14px; border:none; background:#0066cc; color:white; font-size:16px; font-weight:bold; border-radius:6px; cursor:pointer; transition:background 0.3s;}
button[type="submit"]:hover {background:#004999;}

/* Go Back Button */
.back-button {
  position: absolute;
  top: 20px; /* above container */
  left: 10px;
  background-color: #002f5f;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 8px 16px;
  font-size: 0.95em;
  cursor: pointer;
  text-decoration: none;
  transition: background 0.3s ease;
}
.back-button:hover {background-color: #004a8b;}
.success {color:green; margin-bottom:15px; text-align:center;}
.error {color:red; margin-bottom:15px; text-align:center;}
</style>
</head>
<body>
    <a href="employee_home.php" class="back-button">⬅ Go Back</a>

<div class="container">
    <form class="profile-form" method="POST">
        <h2>Edit Employee Profile</h2>

        <?php if(!empty($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($employee['emp_name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="empid">Employee ID</label>
            <input type="text" id="empid" value="<?= htmlspecialchars($employee['emp_id'] ?? '') ?>" disabled>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($employee['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($employee['contact'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="branch">Branch</label>
            <input type="text" id="branch" name="branch" value="<?= htmlspecialchars($employee['emp_branch'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="post">Post</label>
            <input type="text" id="post" name="post" value="<?= htmlspecialchars($employee['emp_post'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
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
        <button type="submit">Save Changes</button>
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
