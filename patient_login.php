<?php
session_start();
include('config.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $query = "SELECT * FROM patients WHERE phone = '$phone' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['patient_phone'] = $user['phone'];
        header("Location: patient_dashboard.php");
    } else {
        echo "<script>alert('ভুল তথ্য!'); window.location.href='index.php';</script>";
    }
}
?>