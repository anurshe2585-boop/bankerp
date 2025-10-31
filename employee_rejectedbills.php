<?php
session_start();
include_once 'db.php';

if (!isset($_SESSION['emp_id'])) {
    header("Location: login.php");
    exit();
}

// ---------- Handle Reapply Form Submission ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reapply_submit'])) {
    $billId = $_POST['bill_id'];
    $glName = $_POST['glName'];
    $description = $_POST['description'];
    $billDate = $_POST['billDate'];
    $period = $_POST['period'];
    $contactName = $_POST['contactName'];
    $contactNumber = $_POST['contactNumber'];

    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true); // Create folder if not exists
    }

    $targetFilePath = null;

    // File upload handling (only if file is uploaded)
    if (isset($_FILES["attachment"]) && $_FILES["attachment"]["error"] === UPLOAD_ERR_OK) {
        $fileName = basename($_FILES["attachment"]["name"]);
        $targetFilePath = $uploadDir . time() . "_" . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        $allowedTypes = array('pdf', 'doc', 'docx', 'jpg', 'png');
        if (in_array(strtolower($fileType), $allowedTypes)) {
            if (!move_uploaded_file($_FILES["attachment"]["tmp_name"], $targetFilePath)) {
                echo "<script>alert('File upload failed. Please try again.');</script>";
                exit;
            }
        } else {
            echo "<script>alert('Invalid file type. Allowed: PDF, DOC, DOCX, JPG, PNG');</script>";
            exit;
        }
    }

    // Update the bill record in database
    $sql = "UPDATE bills_master
            SET gl_name=?, description=?, bill_date=?, bill_period=?, 
                contact_name=?, contact_number=?, file_path=?, status='0'
            WHERE bill_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssi", $glName, $description, $billDate, $period, $contactName, $contactNumber, $targetFilePath, $billId);
    $stmt->execute();

    echo "<script>alert('Bill #$billId successfully reapplied!'); window.location='employee_rejectedbills.php';</script>";
    exit;
}

// ---------- Fetch Rejected Bills ----------
$sql = "SELECT * FROM bills_master WHERE status='2' ORDER BY created_at DESC";
$result = $conn->query($sql);
$rejectedBills = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rejectedBills[$row['bill_id']] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Rejected Bills - Shiv Samarth Bank</title>
  <style>
    * {margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;}
    body {display: flex; min-height: 100vh; background-color: #f4f6f8;}
    .main-content {margin-left: 220px; margin-top: 60px; padding: 30px; flex: 1;}
    .form-section {background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 30px;}
    .form-section h2 {margin-bottom: 20px; color: #002f5f;}
    table {width: 100%; border-collapse: collapse; margin-top: 15px;}
    th, td {padding: 12px 15px; border-bottom: 1px solid #ccc;text-align:left;}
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

    <?php if (!isset($_GET['bill_id'])): ?>
      <!-- Rejected Bills Table -->
      <div class="form-section">
        <h2>Rejected Bills</h2>
        <table>
          <thead>
            <tr>
              <th>Bill ID</th>
              <th>GL Name</th>
              <th>Date</th>
              <th>Period</th>
              <th>Reason</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($rejectedBills) > 0): ?>
              <?php foreach ($rejectedBills as $id => $bill): ?>
                <tr>
                  <td><?= htmlspecialchars($bill['bill_id']) ?></td>
                  <td><?= htmlspecialchars($bill['gl_name']) ?></td>
                  <td><?= htmlspecialchars($bill['bill_date']) ?></td>
                  <td><?= htmlspecialchars($bill['bill_period']) ?></td>
                  <td><?= htmlspecialchars($bill['comment']) ?></td>
                  <td><a class="btn-reapply" href="?bill_id=<?= $id ?>">Reapply</a></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" style="text-align:center; padding:20px;">No rejected bills found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    <?php else: ?>
      <!-- Reapply Form -->
      <?php
        $billId = $_GET['bill_id'];
        $data = $rejectedBills[$billId] ?? null;
        if (!$data): ?>
          <p>Invalid Bill ID.</p>
      <?php else: ?>
      <div class="form-section">
        <h2>Reapply for Bill ID: <?= htmlspecialchars($billId) ?></h2>
        <form method="POST" enctype="multipart/form-data">
          <input type="hidden" name="bill_id" value="<?= htmlspecialchars($billId) ?>">
          
          <div class="form-group">
            <label for="glName">Bill GL Name</label>
            <input type="text" id="glName" name="glName" value="<?= htmlspecialchars($data['gl_name']) ?>" required />
          </div>

          <div class="form-group">
            <label for="description">Bill Description</label>
            <textarea id="description" name="description" required><?= htmlspecialchars($data['description']) ?></textarea>
          </div>

          <div class="form-group">
            <label for="billDate">Bill Date</label>
            <input type="date" id="billDate" name="billDate" value="<?= htmlspecialchars($data['bill_date']) ?>" required />
          </div>

          <div class="form-group">
            <label for="period">Bill Period</label>
            <input type="text" id="period" name="period" value="<?= htmlspecialchars($data['bill_period']) ?>" required />
          </div>

          <div class="form-group">
            <label for="contactName">Contact Person Name</label>
            <input type="text" id="contactName" name="contactName" value="<?= htmlspecialchars($data['contact_name']) ?>" required />
          </div>

          <div class="form-group">
            <label for="contactNumber">Contact Person Number</label>
            <input type="tel" id="contactNumber" name="contactNumber" value="<?= htmlspecialchars($data['contact_number']) ?>" required />
          </div>

          <div class="form-group">
            <label for="attachment">Attach Bill File</label>
            <input type="file" id="attachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.png" value="<?= htmlspecialchars($data['file_path'])?>" required />
          </div>

          <div class="form-actions">
            <a href="employee_rejectedbills.php" class="back-button">Go Back</a>
            <button type="submit" name="reapply_submit">Submit Reapplied Bill</button>
          </div>
        </form>
      </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
  
<script>
  // ✅ Convert PHP bills array to JS array
  const bills = <?php echo json_encode($bills); ?>;
  const billsPerPage = 5;
  let currentPage = 1;
  let filteredBills = [...bills];

  function getStatusInfo(statusValue) {
    if (statusValue == 1) return { text: "Approved", cls: "approved" };
    if (statusValue == 2) return { text: "Rejected", cls: "rejected" };
    return { text: "Pending", cls: "pending" };
  }

  function renderBillList() {
    const container = document.getElementById("billListContainer");
    const pagination = document.getElementById("paginationContainer");
    container.innerHTML = "";
    pagination.innerHTML = "";

    if (filteredBills.length === 0) {
      container.innerHTML = "<p style='padding: 20px; color: #777;'>No bills found.</p>";
      return;
    }

    const totalPages = Math.ceil(filteredBills.length / billsPerPage);
    const startIndex = (currentPage - 1) * billsPerPage;
    const endIndex = startIndex + billsPerPage;
    const pageBills = filteredBills.slice(startIndex, endIndex);

    pageBills.forEach(bill => {
      const s = getStatusInfo(bill.status);
      const div = document.createElement("div");
      div.className = "bill-item";
      div.onclick = () => showBillDetails(filteredBills.indexOf(bill));
      div.innerHTML = `
        <div class="bill-info">
          <h4>${bill.gl_name}</h4>
          <p>Date: ${bill.bill_date}</p>
          <p>Period: ${bill.bill_period}</p>
          <p>Description: ${bill.description}</p>
        </div>
        <div class="status ${s.cls}">${s.text}</div>
      `;
      container.appendChild(div);
    });

    // Pagination Controls
    if (totalPages > 1) {
      if (currentPage > 1) {
        const prev = document.createElement("button");
        prev.textContent = "⟨ Prev";
        prev.className = "back-button";
        prev.onclick = () => { currentPage--; renderBillList(); };
        pagination.appendChild(prev);
      }

      for (let i = 1; i <= totalPages; i++) {
        const btn = document.createElement("button");
        btn.textContent = i;
        btn.className = "back-button";
        btn.style.backgroundColor = i === currentPage ? "#004a8b" : "#002f5f";
        btn.onclick = () => { currentPage = i; renderBillList(); };
        pagination.appendChild(btn);
      }

      if (currentPage < totalPages) {
        const next = document.createElement("button");
        next.textContent = "Next ⟩";
        next.className = "back-button";
        next.onclick = () => { currentPage++; renderBillList(); };
        pagination.appendChild(next);
      }
    }
  }

  function searchBills() {
    const searchTerm = document.getElementById("searchInput").value.toLowerCase().trim();
    filteredBills = bills.filter(bill =>
      bill.gl_name.toLowerCase().includes(searchTerm) ||
      bill.description.toLowerCase().includes(searchTerm) ||
      bill.bill_period.toLowerCase().includes(searchTerm)
    );
    currentPage = 1;
    renderBillList();
  }

  function showBillDetails(index) {
    const bill = bills[index];
    const s = getStatusInfo(bill.status);

    document.getElementById("glName").textContent = bill.gl_name;
    document.getElementById("billDate").textContent = bill.bill_date;
    document.getElementById("billPeriod").textContent = bill.bill_period;
    document.getElementById("billDescription").textContent = bill.description;
    document.getElementById("contactName").textContent = bill.contact_name;
    document.getElementById("contactNumber").textContent = bill.contact_number;

    const statusEl = document.getElementById("billStatus");
    statusEl.textContent = s.text;
    statusEl.className = `status ${s.cls}`;

    const file = bill.file_path
      ? `<a href="${bill.file_path}" target="_blank">View File</a>`
      : "No file attached";
    document.getElementById("attachedFile").innerHTML = file;

    document.getElementById("billListView").style.display = "none";
    document.getElementById("billDetailView").style.display = "block";
  }

  function goBack() {
    document.getElementById("billDetailView").style.display = "none";
    document.getElementById("billListView").style.display = "block";
    renderBillList();
  }

  // Initial Render
  renderBillList();
</script>
</body>
</html>
