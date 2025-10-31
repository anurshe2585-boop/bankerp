<?php
session_start();
include_once 'db.php';

// Example: assuming employee's branch is stored in session after login
if (!isset($_SESSION['emp_id'])) {
    die("You are not authorized to view this page.");
}

$employee_branch = $_SESSION['emp_branch'];

// ✅ Fetch employees from the same branch whose status = 1 (Accepted)
$stmt = $conn->prepare("
    SELECT emp_id, emp_name,emp_branch, emp_joining_date, emp_post, email, contact
    FROM employee_master 
    WHERE emp_branch = ? AND status = 1
");
$stmt->bind_param("s", $employee_branch);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees in Your Branch</title>
    <style>
        * {margin:0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;}
        body {display: flex; min-height: 100vh; background-color: #f4f6f8;}
        .main-content {margin-left: 220px; margin-top: 60px; padding: 30px; flex: 1;}
        .form-section {background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-top:0;}
        .form-section h2 {margin-bottom: 20px; color: #002f5f;}
        table {width: 100%; border-collapse: collapse; margin-top: 15px;}
        th, td {padding: 12px 15px; border-bottom: 1px solid #ccc; text-align:left;}
        th {background-color: #002f5f; color: white;}
        .btn-reapply {background-color: #0066cc; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none;}
        .btn-reapply:hover {background-color: #004999;}
        .form-group {margin-bottom: 20px;}
        .form-group label {display: block; margin-bottom: 6px; font-weight: 600; color: #333;}
        .form-group input, .form-group textarea {width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 1em;}
        .form-group textarea {resize: vertical; height: 100px;}
        .form-actions {text-align: right;}
        .form-actions button {background-color: #002f5f; color: white; padding: 10px 20px; font-size: 1em; border: none; border-radius: 6px; cursor: pointer;}
        .form-actions button:hover {background-color: #004080;}
         .back-button {
  display: inline-block;
  margin-bottom: 25px;
  background-color: #002f5f;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 10px 18px;
  font-size: 0.95em;
  cursor: pointer;
  text-decoration: none;
  transition: background 0.3s ease, transform 0.2s ease;
}
.back-button:hover {
  background-color: #004a8b;
  transform: translateY(-2px);
}
    </style>
</head>
<body>
<?php include_once 'employee_headsider.php'; ?>
<div class="main-content">
    <a href="employee_home.php" class="back-button">⬅ Go Back</a>
    <div class="form-section">
        <h2>Employees</h2>
        <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Branch</th>
                <th>Joining Date</th>
                <th>Position</th>
                <th>Email</th>
                <th>Contact</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['emp_id']); ?></td>
                <td><?php echo htmlspecialchars($row['emp_name']); ?></td>
                <td><?php echo htmlspecialchars($row['emp_branch']); ?></td>
                <td><?php echo htmlspecialchars($row['emp_joining_date']); ?></td>
                <td><?php echo htmlspecialchars($row['emp_post']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['contact']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
        <div class="no-data">No accepted employees found in your branch.</div>
        <?php endif; ?>

        <?php
        $stmt->close();
        $conn->close();
        ?>
    </div>
</div>

</body>
</html>
