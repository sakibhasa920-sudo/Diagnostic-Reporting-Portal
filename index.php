<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Science Diagnostic | Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Hind+Siliguri:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-sky: #00a8e8; --white: #ffffff; --text-dark: #2c3e50; }
        body { font-family: 'Poppins', 'Hind Siliguri', sans-serif; background-color: #f0f4f8; margin: 0; padding: 0; }
        .header { background: linear-gradient(180deg, var(--primary-sky) 0%, #0086ba 100%); color: var(--white); padding: 30px 20px 60px; text-align: center; border-bottom-left-radius: 40px; border-bottom-right-radius: 40px; }
        .logo-box img { width: 130px; margin-bottom: 10px; filter: drop-shadow(0px 4px 8px rgba(0,0,0,0.15)); }
        .report-btn { display: inline-block; margin-top: 15px; background: #fff; color: var(--primary-sky); padding: 8px 20px; border-radius: 20px; text-decoration: none; font-weight: 600; font-size: 14px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); cursor: pointer; border: none; }
        .container { max-width: 500px; margin: -30px auto 40px; background: var(--white); padding: 25px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px; color: #555; }
        input, textarea, select { width: 100%; padding: 10px; border: 1.5px solid #e0e6ed; border-radius: 10px; font-size: 14px; box-sizing: border-box; outline: none; }

        /* সার্চ বার */
        .search-box { margin-bottom: 10px; position: relative; }
        .search-box i { position: absolute; left: 12px; top: 12px; color: #aaa; }
        .search-box input { padding-left: 35px; background: #f8fbff; }

        /* গুছানো টেস্ট লিস্ট (Grid System) */
        .test-card-list { 
            display: grid; 
            grid-template-columns: 1fr 1fr; /* ২ কলামে সাজানো */
            gap: 10px;
            border: 1px solid #edf2f7; 
            border-radius: 12px; 
            max-height: 250px; 
            overflow-y: auto; 
            margin-top: 5px; 
            padding: 10px;
            background: #fafafa; 
        }
        .test-row { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 8px 10px; 
            border: 1px solid #eee;
            border-radius: 8px;
            background: #fff;
            font-size: 13px; 
            transition: 0.2s; 
        }
        .test-row:hover { border-color: var(--primary-sky); background: #f0f7ff; }
        .test-row label { cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 500; width: 100%; }
        .test-row input { width: auto; cursor: pointer; }
        .price-tag { font-weight: 600; color: var(--primary-sky); font-size: 11px; white-space: nowrap; }

        .btn-submit { background: linear-gradient(135deg, var(--primary-sky), #007bff); color: white; border: none; padding: 12px; width: 100%; border-radius: 10px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 10px; }
        #loginSection { display: none; margin-top: 10px; padding: 15px; border: 2px dashed var(--primary-sky); border-radius: 15px; background: #f9fdff; }
        .total-display { text-align: right; font-weight: 700; color: #e74c3c; margin-top: 10px; font-size: 16px; border-top: 2px dashed #eee; padding-top: 10px; }

        /* মোবাইলের জন্য ১ কলাম */
        @media (max-width: 400px) { .test-card-list { grid-template-columns: 1fr; } }
    </style> 
</head> 
<body> 
<div class="header">
     <div class="logo-box"><img src="logo.png" alt="Logo"></div>
     <h1>ল্যাব সাইন্স ডায়াগনস্টিক</h1>
     <button class="report-btn" onclick="toggleLogin()"><i class="fa-solid fa-file-arrow-down"></i> রিপোর্ট ডাউনলোড করুন</button> 
</div> 
<div class="container">
     <div id="loginSection">
         <h3 style="text-align:center; font-size:18px; margin-top:0;">পেশেন্ট লগইন</h3>
         <form action="patient_login.php" method="POST">
             <div class="form-group"><label>মোবাইল নম্বর</label><input type="text" name="phone" placeholder="017XXXXXXXX" required></div>
             <div class="form-group"><label>পাসওয়ার্ড</label><input type="password" name="password" placeholder="******" required></div>
             <button type="submit" class="btn-submit" style="background:#007bff;">লগইন করুন</button>
             <p style="text-align:center; font-size:12px; margin-top:10px;"><a href="javascript:void(0)" onclick="toggleLogin()">অর্ডার ফর্মে ফিরে যান</a></p>
         </form>
     </div>

     <div id="orderForm">
         <h3 style="text-align:center; font-size:18px; margin-top:0;">টেস্ট অর্ডার ফর্ম</h3>
         <form action="submit.php" method="POST">
             <div class="form-group"><label>রোগীর নাম</label><input type="text" name="name" placeholder="রোগীর নাম লিখুন" required></div>
             <div class="form-group"><label>মোবাইল নম্বর</label><input type="text" name="phone" placeholder="মোবাইল নম্বর লিখুন" required></div>
             
             <div class="form-group">
                 <label>টেস্ট সিলেক্ট করুন</label>
                 <div class="search-box">
                     <i class="fa-solid fa-magnifying-glass"></i>
                     <input type="text" id="testSearch" placeholder="টেস্টের নাম দিয়ে সার্চ করুন..." onkeyup="searchTest()">
                 </div>
                 
                 <div class="test-card-list" id="testList">
                     <?php
                     $tests = mysqli_query($conn, "SELECT * FROM tests ORDER BY test_name ASC");
                     while($t = mysqli_fetch_assoc($tests)) {
                         echo "<div class='test-row'>
                                 <label><input type='checkbox' name='test[]' value='".$t['test_name']."' data-price='".$t['price']."' class='test-checkbox'> ".$t['test_name']."</label>
                                 <span class='price-tag'>".$t['price']." ৳</span>
                               </div>";
                     }
                     ?>
                 </div>
                 <div class="total-display">মোট বিল: <span id="totalBill">0</span> ৳</div>
                 <input type="hidden" name="total_amount" id="total_amount_val" value="0">
             </div>

             <div class="form-group"><label>পেমেন্ট পদ্ধতি</label>
                 <select name="payment_method">
                     <option value="Cash">Cash on Delivery</option>
                     <option value="Online">Online Payment</option>
                 </select>
             </div>
             <button type="submit" name="submit_order" class="btn-submit">অর্ডার সম্পন্ন করুন</button>
         </form>
     </div> 
</div> 

<script>
     function toggleLogin() {
         var login = document.getElementById("loginSection");
         var order = document.getElementById("orderForm");
         if (login.style.display === "none" || login.style.display === "") {
             login.style.display = "block"; order.style.display = "none";
         } else {
             login.style.display = "none"; order.style.display = "block";
         }
     }

     function searchTest() {
         var input = document.getElementById("testSearch").value.toUpperCase();
         var rows = document.getElementById("testList").getElementsByClassName("test-row");
         for (var i = 0; i < rows.length; i++) {
             var txtValue = rows[i].textContent || rows[i].innerText;
             rows[i].style.display = txtValue.toUpperCase().indexOf(input) > -1 ? "flex" : "none";
         }
     }

     document.addEventListener('change', function(e) {
         if (e.target.classList.contains('test-checkbox')) {
             let total = 0;
             document.querySelectorAll('.test-checkbox:checked').forEach(checked => {
                 total += parseInt(checked.getAttribute('data-price'));
             });
             document.getElementById('totalBill').innerText = total;
             document.getElementById('total_amount_val').value = total;
         }
     });
</script> 
</body> 
</html>