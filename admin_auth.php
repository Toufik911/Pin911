<?php
session_start();

$host = "localhost";
$dbname = "worldskillsoran";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Connection Failed: ".$e->getMessage());
}

$login_msg = "";
$register_msg = "";


if(isset($_POST['login'])){
    $email = $_POST['login_email'] ?? '';
    $password_input = $_POST['login_password'] ?? '';

    if($email && $password_input){
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role='admin'");
        $stmt->execute([$email]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if($admin && password_verify($password_input, $admin['password'])){
            $_SESSION['admin_id'] = $admin['user_id'];
            $_SESSION['admin_name'] = $admin['username'];

            header("Location: admin_dashboard.php");
            exit;
        } else {
            $login_msg = " البريد الإلكتروني أو كلمة المرور غير صحيحة.";
        }
    } else {
        $login_msg = " الرجاء ملء جميع الحقول.";
    }
}


if(isset($_POST['register'])){
    $username = $_POST['reg_username'] ?? '';
    $email = $_POST['reg_email'] ?? '';
    $password_input = $_POST['reg_password'] ?? '';
    $phone = $_POST['reg_phone'] ?? '';

    if($username && $email && $password_input && $phone){
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$email]);

        if($stmt->rowCount() > 0){
            $register_msg = " هذا البريد مستخدم مسبقًا.";
        } else {
            $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username,email,password,phone,role) VALUES (?,?,?,?, 'admin')");

            if($stmt->execute([$username, $email, $hashed_password, $phone])){
                $register_msg = " تم إنشاء حساب المشرف بنجاح!";
            } else {
                $register_msg = " حدث خطأ أثناء إنشاء الحساب.";
            }
        }
    } else {
        $register_msg = " الرجاء ملء جميع الحقول.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل دخول / إنشاء حساب مشرف</title>

<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Tajawal',sans-serif;}
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}
.container{
    width:900px;
    max-width:95%;
    display:flex;
    border-radius:20px;
    overflow:hidden;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(20px);
    box-shadow:0 20px 60px rgba(0,0,0,0.4);
}
.form-section{
    width:50%;
    padding:40px 30px;
    background:rgba(0,0,0,0.3);
    color:white;
    min-height:450px;
    transition:0.3s;
}
h2{text-align:center;margin-bottom:20px;}
.form-group{margin-bottom:15px;}
label{margin-bottom:5px;display:block;font-weight:600;}
input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:rgba(255,255,255,0.2);
    color:white;
}
input:focus{
    background:rgba(255,255,255,0.3);
}
.btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    font-size:18px;
    color:white;
    cursor:pointer;
    background:linear-gradient(45deg,#ff512f,#dd2476);
}
.btn:hover{
    background:linear-gradient(45deg,#ff6a4c,#e43e8b);
}
.toggle-btn{
    margin-top:15px;
    border:none;
    background:none;
    color:white;
    font-weight:bold;
    cursor:pointer;
    text-decoration:underline;
}
.message{
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    text-align:center;
    font-weight:bold;
}
.error{background:rgba(255,0,0,0.25);color:#ffdddd;}
.success{background:rgba(0,255,0,0.25);color:#ddffdd;}
.side-image{
    width:50%;
    background:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80') center/cover;
    filter:brightness(0.8);
}
.admin-badge{
    text-align:center;
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    background:#00000055;
}
</style>
</head>

<body>

<div class="container">

    <div class="side-image"></div>

    <div class="form-section" id="loginForm">
        <h2>دخول المشرفين</h2>
        <div class="admin-badge"> الوصول الخاص بالمشرفين</div>

        <?php if($login_msg) echo "<div class='message error'>$login_msg</div>"; ?>

        <form method="POST">
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="login_email" required>
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="password" name="login_password" required>
            </div>
            <button class="btn" name="login">تسجيل الدخول</button>
        </form>

        <button class="toggle-btn" onclick="toggleForms()">إنشاء حساب مشرف جديد</button>
    </div>

    <div class="form-section" id="registerForm" style="display:none;">
        <h2>إنشاء حساب مشرف</h2>

        <?php if($register_msg): ?>
            <div class='message <?= strpos($register_msg,'نجاح')!==false ? 'success':'error' ?>'>
                <?= $register_msg ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="reg_username" required>
            </div>
            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="reg_email" required>
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="password" name="reg_password" required>
            </div>
            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="text" name="reg_phone" required>
            </div>
            <button class="btn" name="register">إنشاء الحساب</button>
        </form>

        <button class="toggle-btn" onclick="toggleForms()">العودة لتسجيل الدخول</button>
    </div>

</div>

<script>
function toggleForms(){
    document.getElementById('loginForm').style.display =
        document.getElementById('loginForm').style.display === 'none' ? 'block' : 'none';
    document.getElementById('registerForm').style.display =
        document.getElementById('registerForm').style.display === 'none' ? 'block' : 'none';
}
</script>

</body>
</html>
