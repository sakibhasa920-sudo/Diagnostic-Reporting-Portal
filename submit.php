<?php
include('config.php');

if (isset($_POST['submit_order'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $total_amount = mysqli_real_escape_string($conn, $_POST['total_amount']);
    
    // মোবাইল নম্বরের শেষ ৪ ডিজিট পাসওয়ার্ড হিসেবে সেট করা
    $password = substr($phone, -4); 
    
    if (isset($_POST['test'])) {
        $test_names = implode(', ', $_POST['test']);
    } else {
        echo "<script>alert('অন্তত একটি টেস্ট সিলেক্ট করুন'); window.location.href='index.php';</script>";
        exit();
    }

    // password কলামসহ ডাটা ইনসার্ট
    $sql = "INSERT INTO orders (name, phone, password, test_names, total_amount, payment_status) 
            VALUES ('$name', '$phone', '$password', '$test_names', '$total_amount', 'Pending')";
    
    if (mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        header("Location: receipt.php?id=" . $last_id);
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }
}
?>