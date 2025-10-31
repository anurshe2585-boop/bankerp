<?php
session_start();
include_once 'db.php';

// Example: assuming employee's branch is stored in session after login
if (!isset($_SESSION['emp_id'])) {
    die("You are not authorized to view this page.");
}

// Handle accept/reject form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emp_id = $_POST['emp_id'];
    $action = $_POST['action'];

    if ($action === 'accept') {
        $status = 1; // accepted
    } elseif ($action === 'reject') {
        $status = 2; // rejected
    } else {
        $status = 0; // pending or invalid
    }

    $update = $conn->prepare("UPDATE employee_master SET status = ? WHERE emp_id = ?");
    $update->bind_param("ii", $status, $emp_id);
    $update->execute();
    $update->close();

    // refresh to show updated list
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch employees from the same branch
$stmt = $conn->prepare("SELECT emp_id, emp_name, emp_joining_date, emp_post, email, contact, emp_branch, status FROM employee_master");

if (!$stmt) {
    die("❌ SQL Prepare failed: " . $conn->error);
}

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
        .form-section {background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-top: 50px;}
        .form-section h2 {margin-bottom: 20px; color: #002f5f;}
        table {width: 100%; border-collapse: collapse; margin-top: 15px;}
        th, td {padding: 12px 15px; border-bottom: 1px solid #ccc;text-align:left;}
        th {background-color: #002f5f; color: white;}
        .btn {padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: 500;}
        .btn-accept {background-color: #28a745; color: white;}
        .btn-accept:hover {background-color: #218838;}
        .btn-reject {background-color: #dc3545; color: white;}
        .btn-reject:hover {background-color: #c82333;}
        .status {font-weight: bold;}
        .status.pending {color: orange;}
        .status.accepted {color: green;}
        .status.rejected {color: red;}
        .no-data {text-align: center; padding: 20px; color: #777;}
        .back-button {
            position: absolute;
            top: 80px;
            left: 240px;
            background-color: #002f5f;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 18px;
            font-size: 0.95em;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s ease, transform 0.2s ease;
            z-index: 10;
        }
        .back-button:hover {
            background-color: #004a8b;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<?php include_once 'manager_headsider.php'; ?>

<div class="main-content">
    <a href="manager_home.php" class="back-button">⬅ Go Back</a>
    <div class="form-section">
        <h2>Employees in Your Branch</h2>

        <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Joining Date</th>
                <th>Position</th>
                <th>Email</th>
                <th>Branch</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['emp_id']); ?></td>
                <td><?= htmlspecialchars($row['emp_name']); ?></td>
                <td><?= htmlspecialchars($row['emp_joining_date']); ?></td>
                <td><?= htmlspecialchars($row['emp_post']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['emp_branch']); ?></td>
                <td><?= htmlspecialchars($row['contact']); ?></td>
                <td>
                    <?php
                        if ($row['status'] == 1) echo '<span class="status accepted">Accepted</span>';
                        elseif ($row['status'] == 2) echo '<span class="status rejected">Rejected</span>';
                        else echo '<span class="status pending">Pending</span>';
                    ?>
                </td>
                <td>
                    <a href=""></a>
                </td>
                <td>
                    <?php if ($row['status'] == 0): // show buttons only if pending ?>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="emp_id" value="<?= $row['emp_id']; ?>">
                            <button type="submit" name="action" value="accept" class="btn btn-accept">Accept</button>
                        </form>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="emp_id" value="<?= $row['emp_id']; ?>">
                            <button type="submit" name="action" value="reject" class="btn btn-reject">Reject</button>
                        </form>
                    <?php else: ?>
                        <em>Action Taken</em>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
        <div class="no-data">No employees found in your branch.</div>
        <?php endif; ?>

        <?php
        $stmt->close();
        $conn->close();
        ?>
    </div>
</div>

</body>
</html>
