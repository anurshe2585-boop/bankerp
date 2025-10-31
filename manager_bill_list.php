<?php
session_start();
include_once 'db.php';

// Example: assuming employee's branch is stored in session after login
if (!isset($_SESSION['emp_id'])) {
    header("Location: login.php");
    exit();
}

$employee_id = $_SESSION['emp_id'];

// Handle Accept/Reject form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bill_id = $_POST['bill_id'];
    $action = $_POST['action'];
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

    if ($action === 'accept') {
        $status = 1; // accepted
    } elseif ($action === 'reject') {
        $status = 2; // rejected
    } else {
        $status = 0; // pending
    }

    $update = $conn->prepare("UPDATE bills_master SET status = ?, comment = ? WHERE bill_id = ?");
    $update->bind_param("isi", $status, $comment, $bill_id);
    $update->execute();
    $update->close();

    // refresh to show updated list
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch bills from the same branch
$stmt = $conn->prepare( "SELECT b.*, e.emp_name AS employee_name
        FROM bills_master as b
        JOIN employee_master as e ON b.contact_name = e.emp_name
        WHERE e.emp_branch = (SELECT emp_branch FROM employee_master WHERE emp_id = ?)
        ORDER BY b.created_at DESC");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bills in Your Branch</title>
    <style>
        * {margin:0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;}
        body {display: flex; min-height: 100vh; background-color: #f4f6f8;}
        .main-content {margin-left: 220px; margin-top: 60px; padding: 30px; flex: 1;}
        .form-section {background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-top: 50px;}
        .form-section h2 {margin-bottom: 20px; color: #002f5f;}
        .bill-item {background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 15px; margin-bottom: 10px; cursor: pointer; transition: all 0.2s ease;}
        .bill-item:hover {background: #f0f7ff;}
        .bill-details {display: none; padding-top: 15px; border-top: 1px solid #ccc; margin-top: 10px;}
        .btn {padding: 8px 14px; border: none; border-radius: 4px; cursor: pointer; font-weight: 500; margin-top: 10px;}
        .btn-accept {background-color: #28a745; color: white;}
        .btn-accept:hover {background-color: #218838;}
        .btn-reject {background-color: #dc3545; color: white;}
        .btn-reject:hover {background-color: #c82333;}
        .status {font-weight: bold;}
        .status.pending {color: orange;}
        .status.accepted {color: green;}
        .status.rejected {color: red;}
        .comment-box {margin-top: 10px; display: none;}
        .comment-box textarea {width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc; resize: none; height: 80px;}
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
    <script>
        function toggleDetails(id) {
            const details = document.getElementById('details-' + id);
            details.style.display = details.style.display === 'block' ? 'none' : 'block';
        }
         function showCommentBox(id) {
    document.querySelectorAll('.comment-box').forEach(el => el.style.display = 'none');
    document.getElementById('comment-box-' + id).style.display = 'block';
        }
        
    </script>
</head>
<body>
<?php include_once 'manager_headsider.php'; ?>

<div class="main-content">
    <a href="manager_home.php" class="back-button">⬅ Go Back</a>
    <div class="form-section">
        <h2>Bills in Your Branch</h2>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="bill-item" onclick="toggleDetails(<?= $row['bill_id']; ?>)">
                    <strong><?= htmlspecialchars($row['gl_name']); ?></strong>
                    <span style="float:right;">
                        <?php
                            if ($row['status'] == 1) echo '<span class="status accepted">Accepted</span>';
                            elseif ($row['status'] == 2) echo '<span class="status rejected">Rejected</span>';
                            else echo '<span class="status pending">Pending</span>';
                        ?>
                    </span>

                    <div class="bill-details" id="details-<?= $row['bill_id']; ?>">
                        <p><strong>Bill ID:</strong> <?= htmlspecialchars($row['bill_id']); ?></p>
                        <p><strong>Bill name:</strong> <?= htmlspecialchars($row['gl_name']); ?></p>
                        <p><strong>Description:</strong> <?= htmlspecialchars($row['description']); ?></p>
                        <p><strong>Employee Name:</strong> <?= htmlspecialchars($row['employee_name']); ?></p>
                        <p><strong>Bill Date:</strong> <?= htmlspecialchars($row['bill_date']); ?></p>
                        <p><strong>Bill Period:</strong> <?= htmlspecialchars($row['bill_period']); ?></p>
                        <?php if ($row['status'] == 0): ?>
                            <form method="POST">
                                <input type="hidden" name="bill_id" value="<?= $row['bill_id']; ?>">
                               <button type="submit" name="action" value="accept"class="btn btn-accept" onclick="event.stopPropagation()">Accept</button>
                               <button type="button"class="btn btn-reject"onclick="event.stopPropagation(); showCommentBox(<?= $row['bill_id']; ?>)">Reject</button>
                                <div class="comment-box" id="comment-box-<?= $row['bill_id']; ?>">
                                    <textarea name="comment" placeholder="Enter rejection comments..." onclick="event.stopPropagation()"></textarea>
                                    <button type="submit" name="action" value="reject" class="btn btn-reject"style="margin-top:8px;"onclick="event.stopPropagation()">Submit Rejection</button>

                                </div>
                            </form>
                        <?php else: ?>
                            <p><strong>Manager Comment:</strong> <?= htmlspecialchars($row['comment']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-data">No bills found in your branch.</div>
        <?php endif; ?>

        <?php
        $stmt->close();
        $conn->close();
        ?>
    </div>
</div>

</body>
</html>
