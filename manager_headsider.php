<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
    }

    /* Sidebar with Slide Animation */
    .sidebar {
      width: 220px;
      background-color: #002f5f;
      color: white;
      padding-top: 60px;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      z-index: 5;
    }
    .nav-item {
      padding: 15px 25px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .nav-item:hover,
    .nav-item.active {
      background-color: #004080;
    }

    /* Header */
    .header {
      position: fixed;
      left: 0;
      right: 0;
      top: 0;
      height: 60px;
      background-color: #ffffff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 30px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      z-index: 10;
    }

    .menu-toggle {
      font-size: 1.5em;
      cursor: pointer;
      color: #002f5f;
      margin-right: 15px;
    }

    .bank-name {
      font-size: 1.4em;
      font-weight: bold;
      color: #002f5f;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .profile {
      position: relative;
      font-size: 1em;
      color: #002f5f;
      cursor: pointer;
    }

    /* Dropdown Box */
    .dropdown {
      position: absolute;
      right: 0;
      top: 45px;
      background-color: #ffffff;
      border: 1px solid #ccc;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      border-radius: 5px;
      display: none;
      flex-direction: column;
      width: 150px;
      z-index: 20;
    }

    .dropdown a {
      padding: 10px 15px;
      text-decoration: none;
      color: #002f5f;
      transition: background 0.3s;
    }

    .dropdown a:hover {
      background-color: #f0f0f0;
    }
  .dropdown.show {
  display: flex; /* or block */
}
/* ✅ Logo Styling */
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

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="nav-item" onclick="location.href='manager_home.php'">🏠 Home</div>
    <div class="nav-item" onclick="location.href='manager_bill_list.php'">📜 Past Bills</div>
    <div class="nav-item" onclick="location.href='manager_emp_list.php'">👥 Employees</div>
  </div>

  <!-- Header -->
  <div class="header">
    <div class="bank-name">
       <img src="uploads/logo1.jpg" alt="Bank Logo" class="bank-logo">
      The Shivsamarth Multi. Co. Op. Credit Soc. Ltd Talmawale
    </div>
    <div class="profile" onclick="toggleDropdown()">
      👤 Profile
      <div class="dropdown" id="dropdownMenu">
        <a href="profile.php">✏️ Edit Profile</a>
        <a href="logout.php">🚪 Logout</a>
      </div>
    </div>
  </div>
  <script>
    function toggleDropdown() {
      document.getElementById('dropdownMenu').classList.toggle('show');
    }

    // Close dropdown when clicking outside
    window.onclick = function(event) {
      if (!event.target.matches('.profile, .profile *')) {
        const dropdown = document.getElementById('dropdownMenu');
        if (dropdown.classList.contains('show')) {
          dropdown.classList.remove('show');
        }
      }
    }
  </script>

</body>
</html>
