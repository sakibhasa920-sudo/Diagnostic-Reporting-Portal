<?php
session_start();

// রোগীর সেশন তথ্য মুছে ফেলা
if(isset($_SESSION['patient_phone'])) {
    unset($_SESSION['patient_phone']);
}

// সেশন পুরোপুরি ধ্বংস করা
session_destroy();

// লগআউট হওয়ার পর সরাসরি আপনার হোম পেজে (index.php) পাঠিয়ে দেওয়া
header("Location: index.php");
exit();
?>