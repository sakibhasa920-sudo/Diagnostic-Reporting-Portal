<?php
include('config.php');
$order_id = $_GET['order_id'];

if($order_id) {
    mysqli_query($conn, "UPDATE orders SET payment_status = 'Paid' WHERE id = '$order_id'");
    echo "<script>alert('পেমেন্ট সফল হয়েছে!'); window.location.href='patient_dashboard.php';</script>";
}
?>