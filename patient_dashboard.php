<?php
session_start();
include('config.php');

if(!isset($_SESSION['patient_phone'])){
    header("Location: index.php");
    exit();
}

$phone = $_SESSION['patient_phone'];
$query = "SELECT * FROM orders WHERE phone = '$phone' ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ডিজিটাল ড্যাশবোর্ড | Lab Science</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #007bff; --success: #22c55e; --dark: #1e293b; }
        body { font-family: 'Hind Siliguri', sans-serif; background: #f1f5f9; margin: 0; padding: 0; }
        .container { max-width: 650px; margin: 30px auto; padding: 0 15px; }
        
        .header { background: var(--dark); color: white; padding: 20px; border-radius: 18px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; box-shadow: 0 10px 15px rgba(0,0,0,0.1); }
        .logout-btn { background: #ef4444; color: white; text-decoration: none; padding: 6px 12px; border-radius: 8px; font-size: 14px; font-weight: bold; }

        .card { background: white; border-radius: 18px; padding: 20px; margin-bottom: 20px; border: 1px solid #e2e8f0; position: relative; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .status-badge { font-size: 11px; padding: 4px 10px; border-radius: 20px; font-weight: bold; }
        .status-ready { background: #dcfce7; color: #15803d; }
        .status-pending { background: #fef9c3; color: #a16207; }

        .report-box { background: #f8fafc; border-radius: 12px; padding: 12px; margin-top: 15px; border: 1px solid #edf2f7; }
        .report-row { display: flex; justify-content: space-between; align-items: center; background: white; padding: 10px; border-radius: 10px; margin-bottom: 8px; border: 1px solid #e2e8f0; }
        .test-name { font-weight: 600; color: #334155; font-size: 14px; }
        
        .action-btns { display: flex; gap: 8px; }
        .btn { text-decoration: none; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: bold; color: white; display: flex; align-items: center; gap: 4px; transition: 0.2s; cursor: pointer; border: none; }
        .btn-dl { background: var(--primary); }
        .btn-pr { background: var(--dark); }
        .btn:hover { opacity: 0.8; transform: scale(1.03); }

        @media print { .header, .logout-btn, .btn, h3 { display: none !important; } }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h2 style="margin: 0; font-size: 20px;">স্বাগতম, Boss!</h2>
            <small>ফোন: <?php echo $phone; ?></small>
        </div>
        <a href="patient_logout.php" class="logout-btn">লগআউট</a>
    </div>

    <h3 style="color: var(--dark); margin-left: 5px;">আপনার ডিজিটাল রিপোর্টসমূহ</h3>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): 
            $order_id = $row['id'];
            $status = isset($row['status']) ? $row['status'] : 'Pending';
        ?>
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-weight:bold; color:#64748b;">আইডি: #<?php echo $order_id; ?></span>
                    <span class="status-badge <?php echo ($status == 'Completed' || $status == 'Ready') ? 'status-ready' : 'status-pending'; ?>">
                        <?php echo ($status == 'Completed' || $status == 'Ready') ? '● রিপোর্ট তৈরি' : '● প্রসেসিং'; ?>
                    </span>
                </div>
                
                <p style="margin: 12px 0 5px; font-weight: 700; color: var(--dark); font-size: 17px;"><?php echo $row['test_names']; ?></p>
                <div style="font-size: 15px; font-weight: bold; color: var(--primary);">মোট বিল: <?php echo $row['total_amount']; ?> ৳</div>

                <div class="report-box">
                    <?php 
                    $report_query = mysqli_query($conn, "SELECT * FROM order_reports WHERE order_id = '$order_id'");
                    if(mysqli_num_rows($report_query) > 0): ?>
                        <?php while($report = mysqli_fetch_assoc($report_query)): ?>
                            <div class="report-row">
                                <span class="test-name"><?php echo $report['test_name']; ?></span>
                                <div class="action-btns">
                                    <a href="reports/<?php echo $report['file_name']; ?>" class="btn btn-dl" download>⬇ ডাউনলোড</a>
                                    <button onclick="printReport('reports/<?php echo $report['file_name']; ?>')" class="btn btn-pr">🖨 প্রিন্ট</button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align:center; font-size:13px; color:#94a3b8; padding: 10px;">ল্যাব থেকে রিপোর্ট আপলোড করা হলে এখানে শো করবে।</div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card" style="text-align:center; padding: 40px;">আপনার কোনো রেকর্ড পাওয়া যায়নি।</div>
    <?php endif; ?>
</div>

<script>
function printReport(url) {
    const printWindow = window.open(url, '_blank');
    printWindow.onload = function() {
        printWindow.print();
    };
}
</script>

</body>
</html>