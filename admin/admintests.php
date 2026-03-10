<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: adminlogin.php"); exit; }
include('../config.php');

if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn, $_POST['tname']);
    $price = mysqli_real_escape_string($conn, $_POST['tprice']);
    mysqli_query($conn, "INSERT INTO tests (test_name, price) VALUES ('$name', '$price')");
}
if(isset($_GET['del'])){
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM tests WHERE id = '$id'");
    header("Location: admintests.php");
    exit();
}
$tests = mysqli_query($conn, "SELECT * FROM tests ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Tests</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; }
        form { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
    </style>
</head>
<body>
<div class="container">
    <a href="admindashboard.php" style="text-decoration:none;">← Back</a>
    <h2>Lab Test Price List</h2>
    <form method="POST">
        <input name="tname" placeholder="Test Name" required style="padding:8px;">
        <input name="tprice" placeholder="Price" required style="padding:8px;">
        <button name="add" style="padding:8px 15px; background:#28a745; color:white; border:none; border-radius:4px;">Add Test</button>
    </form>
    <table>
        <tr><th>Test Name</th><th>Price</th><th>Action</th></tr>
        <?php while($t = mysqli_fetch_assoc($tests)): ?>
        <tr>
            <td><?php echo $t['test_name']; ?></td>
            <td><?php echo $t['price']; ?> TK</td>
            <td><a href="?del=<?php echo $t['id']; ?>" style="color:red; text-decoration:none;" onclick="return confirm('ডিলিট করবেন?')">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>