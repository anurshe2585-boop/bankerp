<?php
session_start();
include_once 'db.php';

if (!isset($_SESSION['emp_id'])) {
    header("Location: login.php");
    exit();
}

// ---------- Fetch Bills ----------
$sql = "SELECT * FROM bills_master ORDER BY created_at DESC";
$result = $conn->query($sql);
$bills = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bills[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Past Bills - ABC National Bank</title>

  <style>
  /* ---------- Reset & Base ---------- */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  }

  body {
    display: flex;
    min-height: 100vh;
    background-color: #f4f6f8;
    color: #333;
  }

  /* ---------- Main Content ---------- */
  .main-content {
    margin-left: 220px;
    margin-top: 60px;
    padding: 30px;
    flex: 1;
    overflow-y: auto;
  }

  /* ---------- Sections ---------- */
  .list-section,
  .detail-section {
    background: #fff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
    margin-bottom: 30px;
    transition: all 0.3s ease;
  }

  .list-section h2,
  .detail-section h2 {
    margin-bottom: 25px;
    color: #002f5f;
    font-size: 1.6em;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 10px;
  }

  /* ---------- Bill Items ---------- */
  .bill-item {
    padding: 18px 22px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    transition: background 0.2s, transform 0.2s;
    cursor: pointer;
    border-radius: 6px;
    margin-bottom: 10px;
  }

  .bill-item:hover {
    background-color: #f0f4f8;
    transform: translateY(-2px);
  }

  .bill-info h4 {
    margin-bottom: 6px;
    color: #002f5f;
    font-size: 1.1em;
  }

  .bill-info p {
    margin: 3px 0;
    font-size: 0.95em;
    color: #555;
  }

  /* ---------- Status Badge ---------- */
  .status {
    font-size: 0.85em;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 20px;
    text-align: center;
    white-space: nowrap;
  }

  .status.approved {
    background-color: #d4edda;
    color: #155724;
  }

  .status.rejected {
    background-color: #f8d7da;
    color: #721c24;
  }

  .status.pending {
    background-color: #fff3cd;
    color: #856404;
  }

  /* ---------- Detail Section ---------- */
  .detail-group {
    margin-bottom: 18px;
  }

  .detail-group label {
    font-weight: bold;
    color: #002f5f;
    display: inline-block;
    width: 140px;
  }

  /* ---------- Buttons ---------- */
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

  /* ---------- Search Input ---------- */
  #searchInput {
    margin-bottom: 25px;
    padding: 12px 15px;
    width: 100%;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1em;
    transition: border-color 0.3s;
  }

  #searchInput:focus {
    outline: none;
    border-color: #002f5f;
    box-shadow: 0 0 5px rgba(0, 47, 95, 0.2);
  }

  /* ---------- Pagination ---------- */
  #paginationContainer {
    margin-top: 20px;
    text-align: center;
  }

  #paginationContainer button {
    margin: 5px;
  }

  /* ---------- Responsive ---------- */
  @media screen and (max-width: 900px) {
    .main-content {
      margin-left: 0;
      margin-top: 20px;
      padding: 20px;
    }

    .bill-item {
      flex-direction: column;
      align-items: flex-start;
    }

    .bill-info h4 {
      font-size: 1em;
    }
  }
  </style>
</head>
<body>

<?php include_once 'employee_headsider.php'; ?>

<div class="main-content">
  <a href="employee_home.php" class="back-button">⬅ Go Back</a>

  <!-- List Section -->
  <div class="list-section" id="billListView">
    <h2>Past Bills History</h2>

    <!-- 🔍 Search bar -->
    <input type="text" id="searchInput" placeholder="Search bills..." onkeyup="searchBills()">

    <!-- 📋 Bills list -->
    <div id="billListContainer"></div>

    <!-- 🔢 Pagination -->
    <div id="paginationContainer"></div>
  </div>

  <!-- Detail Section -->
  <div class="detail-section" id="billDetailView" style="display: none;">
    <h2>Bill Details</h2>
    <div class="detail-group"><label>Bill ID:</label> <span id="billid"></span></div>
    <div class="detail-group"><label>GL Name:</label> <span id="glName"></span></div>
    <div class="detail-group"><label>Date:</label> <span id="billDate"></span></div>
    <div class="detail-group"><label>Period:</label> <span id="billPeriod"></span></div>
    <div class="detail-group"><label>Status:</label> <span id="billStatus" class="status"></span></div>
    <div class="detail-group"><label>Description:</label> <span id="billDescription"></span></div>
    <div class="detail-group"><label>Contact Name:</label> <span id="contactName"></span></div>
    <div class="detail-group"><label>Contact Number:</label> <span id="contactNumber"></span></div>
    <div class="detail-group"><label>Attached File:</label> <span id="attachedFile"></span></div>
    <button class="back-button" onclick="goBack()">← Back to List</button>
  </div>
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
