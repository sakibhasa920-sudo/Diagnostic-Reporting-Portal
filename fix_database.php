<?php
include('config.php');

// orders টেবিলে status কলাম যোগ করার কোড
$sql = "ALTER TABLE orders ADD COLUMN IF NOT EXISTS status VARCHAR(50) DEFAULT 'Pending' AFTER payment_status";

if(mysqli_query($conn, $sql)){
    echo "Status column added successfully! এখন রিপোর্ট আপলোড দিলে আর এরর আসবে না।";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>