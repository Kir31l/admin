<?php
session_start();
if (!isset($_SESSION['admin_email'])) {
    header("Location: index.php#login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Dimple Star</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f4f4;
    }
    .dashboard {
      padding: 40px;
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    h1 {
      color: #218838;
    }
    .logout-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #ECBD2F;
      color: #218838;
      font-weight: bold;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }
    .logout-btn:hover {
      background: #218838;
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="dashboard">
    <h1>Welcome, <?php echo $_SESSION['admin_email']; ?>!</h1>
    <p>This is the admin dashboard. From here, you can manage bookings, users, and more.</p>

    <a href="admin-logout.php" class="logout-btn">Logout</a>
  </div>
</body>
</html>
