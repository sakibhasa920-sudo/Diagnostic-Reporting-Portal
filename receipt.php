<?php
include('config.php');
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Money Receipt #<?php echo $id; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f4; padding: 20px; }
        .receipt { width: 400px; margin: auto; background: #fff; border: 2px solid #333; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .text-center { text-align: center; }
        .header h2 { margin: 0; color: #2c3e50; }
        .info-table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        .info-table td { padding: 8px 0; border-bottom: 1px solid #eee; }
        .login-info { margin: 15px 0; padding: 10px; border: 1px dashed #d63031; background: #fffdf0; text-align: left; }
        .total-box { margin-top: 20px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd; font-size: 18px; font-weight: bold; color: #d63031; }
        .btn-container { display: flex; gap: 10px; margin-top: 25px; }
        .btn { flex: 1; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; text-decoration: none; text-align: center; }
        .btn-print { background: #28a745; color: #fff; }
        .btn-home { background: #007bff; color: #fff; }
        @media print { .btn-container { display: none; } body { background: none; padding: 0; } .receipt { border: 1px solid #000; box-shadow: none; margin: 0 auto; } }
    </style>
</head>
<body>

    <div class="receipt">
        <div class="header text-center">
            <h2>LAB SCIENCE</h2>
            <p>মানি রিসিভ</p>
        </div>
        
        <table class="info-table">
            <tr><td><strong>আইডি:</strong></td><td>#<?php echo $id; ?></td></tr>
            <tr><td><strong>রোগীর নাম:</strong></td><td><?php echo $data['name']; ?></td></tr>
            <tr><td><strong>মোবাইল:</strong></td><td><?php echo $data['phone']; ?></td></tr>
            <tr>
                <td colspan="2"><strong>টেস্ট সমূহ:</strong><br>
                <span style="color: #555;"><?php echo $data['test_names']; ?></span></td>
            </tr>
        </table>

        <div class="login-info">
            <p style="margin: 0; font-size: 13px;">অনলাইনে রিপোর্ট দেখার তথ্য:</p>
            <p style="margin: 3px 0;"><strong>মোবাইল:</strong> <?php echo $data['phone']; ?></p>
            <p style="margin: 0;"><strong>পাসওয়ার্ড:</strong> <?php echo $data['password']; ?></p>
        </div>

        <div class="total-box text-center">
            মোট বিল: <?php echo $data['total_amount']; ?> ৳
        </div>

        <div class="btn-container">
            <button class="btn btn-print" onclick="printAndRedirect()">প্রিন্ট করুন</button>
            <a href="index.php" class="btn btn-home">হোমে ফিরে যান</a>
        </div>
    </div>

    <script>
    function printAndRedirect() {
        window.print();
        window.onafterprint = function() {
            window.location.href = "index.php";
        };
        setTimeout(function() { window.location.href = "index.php"; }, 5000);
    }
    </script>
</body>
</html>