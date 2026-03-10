<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $method = $_POST['payment_method'];
    
    if(!isset($_POST['test'])){
        echo "<script>alert('অনুগ্রহ করে অন্তত একটি টেস্ট সিলেক্ট করুন!'); window.location.href='index.php';</script>";
        exit;
    }

    $tests = implode(", ", $_POST['test']);

    // মোট টাকা হিসাব
    $total_amount = 0;
    foreach($_POST['test'] as $t_name) {
        $q = mysqli_query($conn, "SELECT price FROM tests WHERE test_name = '$t_name'");
        $d = mysqli_fetch_assoc($q);
        $total_amount += $d['price'];
    }

    // ডাটাবেসে অর্ডার সেভ
    $sql = "INSERT INTO orders (name, phone, test, address, payment_status) VALUES ('$name', '$phone', '$tests', '$address', 'Pending')";
    if(mysqli_query($conn, $sql)){
        $order_id = mysqli_insert_id($conn);

        if($method == 'Online') {
            // SSLCommerz স্যান্ডবক্স পেমেন্ট লজিক
            $post_data = array();
            $post_data['store_id'] = "testbox";
            $post_data['store_passwd'] = "testbox@ssl";
            $post_data['total_amount'] = $total_amount;
            $post_data['currency'] = "BDT";
            $post_data['tran_id'] = "ORDER_" . $order_id . "_" . uniqid();
            $post_data['success_url'] = "http://localhost/lab-science/success.php?order_id=$order_id";
            $post_data['fail_url'] = "http://localhost/lab-science/index.php";
            $post_data['cancel_url'] = "http://localhost/lab-science/index.php";

            $direct_api_url = "https://sandbox.sslcommerz.com/gwprocess/v4/api.php";

            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $direct_api_url);
            curl_setopt($handle, CURLOPT_POST, 1);
            curl_setopt($handle, CURLOPT_POSTFIELDS, http_build_query($post_data));
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            $content = curl_exec($handle);
            $result = json_decode($content, true);

            if($result['status'] == 'SUCCESS') {
                echo "<script>window.location.href='".$result['GatewayPageURL']."';</script>";
            } else {
                echo "<h3>Redirecting to Payment Gateway...</h3>";
                echo "পেমেন্ট গেটওয়েতে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।";
            }
        } else {
            // ক্যাশ পেমেন্ট সরাসরি কনফার্মেশন
            echo "<script>alert('অর্ডার সফল হয়েছে! ল্যাবে এসে পেমেন্ট করার জন্য আপনাকে ধন্যবাদ।'); window.location.href='patient_dashboard.php';</script>";
        }
    }
}
?>