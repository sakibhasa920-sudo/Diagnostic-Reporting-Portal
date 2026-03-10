<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: adminlogin.php"); exit; }
include('../config.php');

// ডাটা চেক
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
$total_tests = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tests"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif; margin: 0; display: flex; background: #f4f7f6; }
        .sidebar { width: 220px; height: 100vh; background: #2c3e50; color: #fff; padding: 20px; position: fixed; }
        .sidebar a { display: block; color: #fff; padding: 12px; text-decoration: none; border-bottom: 1px solid #34495e; }
        .sidebar a:hover { background: #34495e; }
        .main { margin-left: 260px; padding: 30px; flex: 1; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: inline-block; min-width: 200px; margin-right: 20px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>Lab Admin</h3>
        <a href="admindashboard.php">Dashboard</a>
        <a href="adminorders.php">Orders</a>
        <a href="admintests.php">Manage Tests</a>
        <a href="adminlogout.php" style="color: #e74c3c;">Logout</a>
    </div>
    <div class="main">
        <h2>Dashboard Overview</h2>
        <div class="card"><h3>Orders</h3><p style="font-size: 30px; margin: 0;"><?php echo $total_orders; ?></p></div>
        <div class="card"><h3>Tests</h3><p style="font-size: 30px; margin: 0;"><?php echo $total_tests; ?></p></div>
    </div>
</body>
</html>