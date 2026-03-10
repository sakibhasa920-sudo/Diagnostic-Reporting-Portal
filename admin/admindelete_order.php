<?php
session_start();
// চেক করা হচ্ছে অ্যাডমিন লগইন আছে কি না
if(!isset($_SESSION['admin'])){ exit; }
include('../config.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // ১. ফোল্ডার (reports/) থেকে রিপোর্ট ফাইলগুলো ফিজিক্যালি মুছে ফেলা
    $report_query = mysqli_query($conn, "SELECT file_name FROM order_reports WHERE order_id = '$id'");
    while($report = mysqli_fetch_assoc($report_query)){
        $file_path = "../reports/" . $report['file_name'];
        if(file_exists($file_path)){ 
            unlink($file_path); 
        }
    }

    // ২. ডাটাবেস থেকে অর্ডারের সব তথ্য মুছে ফেলা
    mysqli_query($conn, "DELETE FROM order_reports WHERE order_id = '$id'");
    mysqli_query($conn, "DELETE FROM orders WHERE id = '$id'");

    // ৩. কাজ শেষ হলে আগের পেজে ফেরত পাঠানো
    header("Location: adminorders.php?msg=Deleted");
    exit();
}
?>