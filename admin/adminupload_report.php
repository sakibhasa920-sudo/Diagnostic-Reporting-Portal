<?php
session_start();
if(!isset($_SESSION['admin'])){ header("Location: adminlogin.php"); exit; }
include('../config.php');

$id = $_GET['id'];
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$id'");
$order = mysqli_fetch_assoc($order_query);

// টেস্টের নামগুলো অ্যারেতে নেওয়া
$test_val = isset($order['test_names']) ? $order['test_names'] : (isset($order['test']) ? $order['test'] : '');
$tests_array = explode(',', $test_val);

if(isset($_POST['upload_all'])){
    $files = $_FILES['reports'];
    foreach($tests_array as $index => $test_name){
        if(!empty($files['name'][$index])){
            $test_name = trim($test_name);
            $file_name = time() . "_" . $files['name'][$index];
            
            // রিপোর্ট ফোল্ডারে ফাইলটি সেভ করা
            move_uploaded_file($files['tmp_name'][$index], "../reports/" . $file_name);
            
            // ইন্ডিভিজুয়াল রিপোর্ট টেবিলে ডাটা ইনসার্ট করা
            mysqli_query($conn, "INSERT INTO order_reports (order_id, test_name, file_name) VALUES ('$id', '$test_name', '$file_name')");
        }
    }
    
    // মূল অর্ডারের স্ট্যাটাস 'Completed' করা যাতে ড্যাশবোর্ডে শো করে
    mysqli_query($conn, "UPDATE orders SET payment_status = 'Completed', status = 'Completed' WHERE id = '$id'");
    
    echo "<script>alert('Reports Uploaded Successfully!'); window.location.href='adminorders.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>রিপোর্ট আপলোড | Lab Science</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 40px; }
        .upload-box { max-width: 600px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .test-item { margin-bottom: 15px; padding: 15px; border: 1px solid #eee; border-radius: 8px; background: #fafafa; }
        .submit-btn { width: 100%; padding: 15px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        .submit-btn:hover { background: #218838; }
    </style>
</head>
<body>

<div class="upload-box">
    <h2 style="color: #333; margin-top: 0;">রিপোর্ট আপলোড করুন: <?php echo $order['name']; ?></h2>
    <p style="color: #666;">মোবাইল: <?php echo $order['phone']; ?></p>
    <hr>
    
    <form method="POST" enctype="multipart/form-data">
        <?php foreach($tests_array as $index => $test): ?>
            <?php if(!empty(trim($test))): ?>
                <div class="test-item">
                    <label><strong><?php echo trim($test); ?>:</strong></label><br><br>
                    <input type="file" name="reports[]" required>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
        
        <button type="submit" name="upload_all" class="submit-btn">সবগুলো একসাথে সাবমিট করুন</button>
    </form>
    
    <br>
    <a href="adminorders.php" style="color: #666; text-decoration: none;">← ফিরে যান</a>
</div>

</body>
</html>