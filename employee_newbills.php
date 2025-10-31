<?php
session_start();
// Start PHP logic at the top
include_once 'db.php'; // 🔹 Include your database connection file

if (!isset($_SESSION['emp_id']) ) {
    header("Location: login.php");
    exit();
}
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $billid = mysqli_real_escape_string($conn, $_POST['billid']);
    $glName = mysqli_real_escape_string($conn, $_POST['glName']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $billDate = $_POST['billDate'];
    $period = mysqli_real_escape_string($conn, $_POST['period']);
    $contactName = mysqli_real_escape_string($conn, $_POST['contactName']);
    $contactNumber = mysqli_real_escape_string($conn, $_POST['contactNumber']);

    // Handle file upload
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true); // Create folder if not exists
    }

    $fileName = basename($_FILES["attachment"]["name"]);
    $targetFilePath = $uploadDir . time() . "_" . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

    // Allow certain file formats
    $allowedTypes = array('pdf', 'doc', 'docx', 'jpg', 'png');
    if (in_array(strtolower($fileType), $allowedTypes)) {
        if (move_uploaded_file($_FILES["attachment"]["tmp_name"], $targetFilePath)) {
            // Insert into database
            $query = "INSERT INTO bills_master (bill_id, gl_name, description, bill_date, bill_period, contact_name, contact_number, file_path, status) 
                      VALUES ('$billid', '$glName', '$description', '$billDate', '$period', '$contactName', '$contactNumber', '$targetFilePath', '0')";

            if (mysqli_query($conn, $query)) {
                $message = "<div class='success'>✅ Bill submitted successfully!</div>";
            } else {
                $message = "<div class='error'>❌ Database error: " . mysqli_error($conn) . "</div>";
            }
        } else {
            $message = "<div class='error'>⚠️ Failed to upload the file.</div>";
        }
    } else {
        $message = "<div class='error'>⚠️ Invalid file type. Only PDF, DOC, DOCX, JPG, and PNG are allowed.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>New Bill - ABC National Bank</title>
  <style>
    /* ---------- Reset & Base ---------- */
/* ---------- Reset & Base ---------- */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

body {
    min-height: 100vh;
    background-color: #f4f6f8;
    display: flex;
    flex-direction: column; /* stack children vertically */
    align-items: center;
}

/* ---------- Main Content ---------- */
.main-content {
    flex: 1;
    width: 100%;
    padding: 30px;
    display: flex;
    justify-content: center; /* center form horizontally */
    position: relative;      /* needed for positioning the back button */
}

/* Form Section remains centered */
.form-section {
    background-color: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    max-width: 900px;
    width: 100%;
    margin-top: 80px;
}

/* ---------- Form Heading ---------- */
.form-section h2 {
    text-align: center;
    color: #002f5f;
    margin-bottom: 25px;
}

/* ---------- Form Layout (Columns) ---------- */
.form-container {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
}

.form-column {
    flex: 1;
    min-width: 300px;
}

/* ---------- Form Groups ---------- */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1em;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #0061ff;
    box-shadow: 0 0 6px rgba(0, 97, 255, 0.3);
    outline: none;
}

.form-group textarea {
    resize: vertical;
    height: 100px;
}

.form-group input[type="file"] {
    padding: 8px;
    font-size: 0.95em;
    border-radius: 8px;
}

/* ---------- Form Actions (Submit Button) ---------- */
.form-actions {
    text-align: center;
    margin-top: 15px;
}

.form-actions button {
    background: linear-gradient(135deg, #0061ff,rgb(5, 23, 113));
    color: #fff;
    padding: 12px 25px;
    font-size: 1em;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 0 6px 12px rgba(0, 97, 255, 0.3);
    transition: all 0.3s ease;
}

.form-actions button:hover {
    background: linear-gradient(135deg, #0048c1,rgb(16, 54, 222));
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0, 72, 193, 0.35);
}

/* ---------- Messages ---------- */
.success, .error {
    text-align: center;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-weight: 600;
}

.success {
    background-color: #e6ffed;
    color: #006b2f;
    border: 1px solid #a5f1c0;
}

.error {
    background-color: #ffe6e6;
    color: #b00020;
    border: 1px solid #f5a3a3;
}

.back-button {
  position: absolute; /* position relative to main-content */
  top: 90px;          /* distance from top */
  left: 250px;         /* distance from left */
  background-color: #002f5f;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 10px 18px;
  font-size: 0.95em;
  cursor: pointer;
  text-decoration: none;
  transition: background 0.3s ease, transform 0.2s ease;
  z-index: 10;        /* make sure it stays on top */
}

.back-button:hover {
  background-color: #004a8b;
  transform: translateY(-2px);
}

/* ---------- Responsive ---------- */
@media screen and (max-width: 768px) {
    .form-container {
        flex-direction: column;
    }
}


  </style>
</head>
<body>

  <?php include_once 'employee_headsider.php'; ?>

  <!-- Main Content -->
  <div class="main-content"> 
<a href="employee_home.php" class="back-button">⬅ Go Back</a>
    <div class="form-section">
      <h2>Create New Bill</h2>
    
      <!-- Display message -->
      <?php if (!empty($message)) echo $message; ?>
<form method="POST" enctype="multipart/form-data">
  <div class="form-container">
    <!-- Left Column -->
    <div class="form-column">
      <div class="form-group">
        <label for="billid">Bill ID</label>
        <input type="text" id="billid" name="billid" required />
      </div>
      <div class="form-group">
        <label for="glName">Bill GL Name</label>
        <input type="text" id="glName" name="glName" required />
      </div>
      <div class="form-group">
        <label for="description">Bill Description</label>
        <textarea id="description" name="description" required></textarea>
      </div>
      <div class="form-group">
        <label for="billDate">Bill Date</label>
        <input type="date" id="billDate" name="billDate" required />
      </div>
    </div>

    <!-- Right Column -->
    <div class="form-column">
      <div class="form-group">
        <label for="period">Bill Period</label>
        <input type="text" id="period" name="period" placeholder="e.g. Jan 2025 - Mar 2025" required />
      </div>
      <div class="form-group">
        <label for="contactName">Contact Person Name</label>
        <input type="text" id="contactName" name="contactName" required />
      </div>
      <div class="form-group">
        <label for="contactNumber">Contact Person Number</label>
        <input type="tel" id="contactNumber" name="contactNumber" pattern="[0-9]{10}" placeholder="e.g. 9876543210" required />
      </div>
      <div class="form-group">
        <label for="attachment">Attach Bill File</label>
        <input type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.png"/>
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit">Submit Bill</button>
  </div>
</form>

      
    </div>
  </div>

</body>
</html>
