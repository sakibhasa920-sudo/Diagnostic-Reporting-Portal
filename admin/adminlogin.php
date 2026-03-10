<?php
// সেশন লাইফটাইম ৩০ দিন পর্যন্ত সেট করা (সেকেন্ডে: ৩০ দিন * ২৪ ঘণ্টা * ৬০ মিনিট * ৬০ সেকেন্ড)
$session_lifetime = 30 * 24 * 60 * 60; 
ini_set('session.gc_maxlifetime', $session_lifetime);
ini_set('session.cookie_lifetime', $session_lifetime);

session_start();

// যদি অলরেডি লগইন থাকে তবে সরাসরি ড্যাশবোর্ডে পাঠিয়ে দিবে
if(isset($_SESSION['admin'])){
    header("Location: admindashboard.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    
    // আপনার দেওয়া ইউজার এবং পাসওয়ার্ড
    if($user == 'admin' && $pass == '112233'){
        $_SESSION['admin'] = 1;
        header("Location: admindashboard.php");
        exit;
    } else {
        $error = "ভুল ইউজারনেম বা পাসওয়ার্ড!";
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Lab Science</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 320px; border: 1px solid #e2e8f0; }
        h2 { text-align: center; color: #1e293b; margin-top: 0; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 15px; }
        button { width: 100%; padding: 12px; background: #007bff; border: none; color: white; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; transition: 0.3s; }
        button:hover { background: #0056b3; box-shadow: 0 4px 12px rgba(0,123,255,0.3); }
        .error { color: #dc3545; font-size: 14px; text-align: center; background: #fee2e2; padding: 8px; border-radius: 4px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Panel</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="user" placeholder="Username" required autocomplete="off">
            <input type="password" name="pass" placeholder="Password" required>
            <button type="submit">লগইন করুন</button>
        </form>
    </div>
</body>
</html>