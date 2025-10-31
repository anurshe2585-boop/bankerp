<?php
session_start();
include_once 'db.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_id = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM employee_master WHERE emp_id=? OR email=?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $login_id, $login_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // ✅ Check if status = 1 (accepted)
        if ($row['status'] != 1) {
            $msg = "<p class='error'>You are not authorized to login. Please contact your manager.</p>";
        } 
        elseif (password_verify($password, $row['password'])) {
            $_SESSION['emp_id'] = $row['emp_id'];
            $_SESSION['emp_name'] = $row['emp_name'];
            $_SESSION['emp_branch'] = $row['emp_branch'];
            $_SESSION['emp_post'] = $row['emp_post'];

            if (strtolower($row['emp_post']) === 'manager') {
                header("Location: manager_home.php");
            } else {
                header("Location: employee_home.php");
            }
            exit();
        } else {
            $msg = "<p class='error'>Invalid password!</p>";
        }
    } else {
        $msg = "<p class='error'>User not found!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Bank ERP</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #2980b9, #6dd5fa);
    }

    .login-card {
      background: white;
      padding: 40px 35px;
      border-radius: 12px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.2);
      width: 350px;
      max-width: 90%;
      text-align: center;
      position: relative;
    }

    .login-card h2 {
      margin-bottom: 25px;
      color: #002f5f;
      font-size: 1.8em;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .login-card input {
      width: 100%;
      padding: 12px 15px;
      margin: 12px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1em;
      transition: 0.3s;
    }

    .login-card input:focus {
      border-color: #2980b9;
      box-shadow: 0 0 5px rgba(41,128,185,0.5);
      outline: none;
    }

    .login-card button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 8px;
      background: #002f5f;
      color: white;
      font-size: 1.1em;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-card button:hover {
      background: #004080;
    }

    .error {
      color: #e74c3c;
      margin-top: 15px;
      font-weight: 500;
      font-size: 0.95em;
      text-align: left;
      background: #fdecea;
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid #f5c6cb;
    }

    .login-card input::placeholder { color: #999; }

    .login-card small { font-size: 0.85em; margin-top: 20px; color: #666; }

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
  <div class="login-card">
    <h2>🔐 Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Employee ID or Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
      <?= $msg; ?>
      <div style="font-size: 1em; margin-top: 10px; color: #666; text-align: center;">
           <p>
           <b>Don't have an account?</b>
           <a href="register.php" style="text-decoration: none; color: #002f5f; margin-left: 5px;">
           <b>Create Account</b>
           </a>
           </p>
        </div>
    </form>
  </div>
</body>
</html>
