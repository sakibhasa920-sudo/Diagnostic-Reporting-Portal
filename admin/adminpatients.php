<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: adminlogin.php"); exit; }
include('../config.php');

if(isset($_POST['add_patient'])){
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    mysqli_query($conn, "INSERT INTO patients (phone, password) VALUES ('$phone', '$pass')");
}

if(isset($_GET['del'])){
    $del_id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM patients WHERE id = '$del_id'");
    header("Location: adminpatients.php");
    exit();
}
$patients = mysqli_query($conn, "SELECT * FROM patients ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Patients</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .box { max-width: 800px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        input { padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-right: 10px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        .btn-del { color: #d63031; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="box">
    <a href="admindashboard.php" style="text-decoration:none;">← Back to Dashboard</a>
    <h2>Patient Login Management</h2>
    <form method="POST">
        <input name="phone" placeholder="Patient Phone" required>
        <input name="password" placeholder="Set Password" required>
        <button name="add_patient">Create Login</button>
    </form>
    <table>
        <tr><th>Phone (User ID)</th><th>Password</th><th>Action</th></tr>
        <?php while($p = mysqli_fetch_assoc($patients)): ?>
        <tr>
            <td><?php echo $p['phone']; ?></td>
            <td><?php echo $p['password']; ?></td>
            <td><a href="adminpatients.php?del=<?php echo $p['id']; ?>" class="btn-del" onclick="return confirm('ডিলিট করতে চান?')">Delete Account</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>