<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: adminlogin.php"); exit; }
include('../config.php');

$filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$query = "SELECT * FROM orders";
if($filter == 'pending') $query .= " WHERE payment_status = 'Pending' OR payment_status = ''";
if($filter == 'completed') $query .= " WHERE payment_status = 'Completed'";
$query .= " ORDER BY id DESC";
$orders = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders | Admin</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; margin: 0; display: flex; }
        .sidebar { width: 240px; background: #2c3e50; height: 100vh; color: white; position: fixed; padding: 20px; }
        .sidebar h3 { text-align: center; border-bottom: 1px solid #3e4f5f; padding-bottom: 15px; margin-bottom: 20px; color: #fff; }
        .sidebar a { display: block; color: #adb5bd; padding: 12px; text-decoration: none; transition: 0.3s; font-size: 15px; }
        .sidebar a:hover, .active { background: #34495e; color: white; border-radius: 5px; }
        
        .main { margin-left: 280px; padding: 30px; width: calc(100% - 280px); }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        
        /* Filter Buttons */
        .btn-f { padding: 8px 18px; text-decoration: none; background: #fff; border: 1px solid #ddd; border-radius: 6px; color: #444; margin-right: 5px; font-weight: 600; font-size: 14px; transition: 0.2s; }
        .btn-f:hover { background: #f8f9fa; }
        .btn-f.active { background: #007bff; color: white; border-color: #007bff; }
        
        /* Table Style */
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #f1f1f1; font-size: 14px; }
        th { background: #007bff; color: white; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:hover { background-color: #fcfcfc; }
        
        /* Badges */
        .badge { padding: 6px 12px; border-radius: 50px; font-size: 11px; font-weight: bold; display: inline-block; }
        .pending { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
        .completed { background: #dcfce7; color: #157347; border: 1px solid #badbcc; }
        
        /* Action Links */
        .action-btns { display: flex; gap: 12px; align-items: center; }
        .btn-upload { color: #0d6efd; text-decoration: none; font-weight: bold; }
        .btn-upload:hover { text-decoration: underline; }
        .btn-delete { color: #dc3545; text-decoration: none; font-weight: bold; cursor: pointer; }
        .btn-delete:hover { color: #a52834; text-decoration: underline; }

        /* Notification Alert */
        .alert-success { background: #d1edda; color: #0f5132; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #badbcc; font-weight: bold; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>LAB ADMIN</h3>
        <a href="admindashboard.php">Dashboard</a>
        <a href="adminorders.php" class="active">Orders</a>
        <a href="adminpatients.php">Patient Access</a>
        <a href="admintests.php">Manage Tests</a>
        <a href="adminlogout.php" style="color:#ff7675; margin-top: 20px; border-top: 1px solid #3e4f5f; padding-top: 20px;">Logout</a>
    </div>

    <div class="main">
        <div class="header-flex">
            <h2 style="margin:0; color:#2c3e50;">Patient Orders Overview</h2>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'Deleted'): ?>
            <div class="alert-success">✅ Boss, অর্ডারটি সফলভাবে ডিলিট করা হয়েছে!</div>
        <?php endif; ?>

        <div style="margin-bottom: 25px;">
            <a href="adminorders.php?status=all" class="btn-f <?php echo $filter=='all'?'active':''; ?>">All Orders</a>
            <a href="adminorders.php?status=pending" class="btn-f <?php echo $filter=='pending'?'active':''; ?>">Pending</a>
            <a href="adminorders.php?status=completed" class="btn-f <?php echo $filter=='completed'?'active':''; ?>">Completed</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient Name</th>
                    <th>Phone</th>
                    <th>Tests Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td><span style="color:#6c757d; font-weight:bold;">#<?php echo $row['id']; ?></span></td>
                    <td><strong><?php echo $row['name']; ?></strong></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td style="max-width: 250px; color: #555;">
                        <?php echo isset($row['test_names']) ? $row['test_names'] : (isset($row['test']) ? $row['test'] : 'N/A'); ?>
                    </td>
                    <td>
                        <span class="badge <?php echo ($row['payment_status']=='Completed')?'completed':'pending'; ?>">
                            <?php echo ($row['payment_status']=='Completed')?'Completed':'Pending'; ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="adminupload_report.php?id=<?php echo $row['id']; ?>" class="btn-upload">Upload</a>
                            <span style="color: #dee2e6;">|</span>
                            <a href="admindelete_order.php?id=<?php echo $row['id']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Boss, আপনি কি নিশ্চিত? এটি ডিলিট করলে ডাটাবেস এবং রিপোর্ট ফোল্ডার থেকে সবকিছু মুছে যাবে!')">
                               Delete
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>