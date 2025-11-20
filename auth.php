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
    die("فشل الاتصال بقاعدة البيانات: ".$e->getMessage());
}

$login_msg = "";
$register_msg = "";

if(isset($_POST['login'])){
    $email = $_POST['login_email'] ?? '';
    $password_input = $_POST['login_password'] ?? '';

    if($email && $password_input){
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($password_input, $user['password'])){
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            header("Location: new_reclamation.php");
            exit;
        } else {
            $login_msg = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
        }
    } else {
        $login_msg = "الرجاء ملء جميع الحقول.";
    }
}

if(isset($_POST['register'])){
    $username = $_POST['reg_username'] ?? '';
    $email = $_POST['reg_email'] ?? '';
    $password_input = $_POST['reg_password'] ?? '';
    $phone = $_POST['reg_phone'] ?? '';

    if($username && $email && $password_input && $phone){
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->rowCount() > 0){
            $register_msg = "هذا البريد مسجل مسبقًا.";
        } else {
            $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username,email,password,phone,role) VALUES (?, ?, ?, ?, 'client')");
            if($stmt->execute([$username, $email, $hashed_password, $phone])){
                $register_msg = "تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.";
            } else {
                $register_msg = "حدث خطأ أثناء إنشاء الحساب.";
            }
        }
    } else {
        $register_msg = "الرجاء ملء جميع الحقول.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول / إنشاء حساب - البريد السريع</title>
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary-color: #285a8f;
    --secondary-color: #3498db;
    --accent-color: #e74c3c;
    --button-color: #e74c3c;
    --light-color: #f4f6f9;
    --dark-color: #2c3e50;
    --text-color: #333;
    --transition: all 0.3s ease;
}

* {
    box-sizing: border-box; 
    margin: 0; 
    padding: 0; 
    font-family: "Tajawal", sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: 
        linear-gradient(rgba(40, 90, 143, 0.9), rgba(53, 122, 189, 0.9)),
        url('https://images.unsplash.com/photo-1556742044-3c52d6e88c62?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
    background-color: var(--light-color);
}

.container {
    width: 1000px;
    max-width: 95%;
    display: flex;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    transition: var(--transition);
}

.container:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 70px rgba(0,0,0,0.4);
}

.form-section {
    width: 50%;
    padding: 50px 40px;
    background: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    min-height: 600px;
    position: relative;
    overflow: hidden;
}

.form-section.active {
    opacity: 1;
    transform: translateX(0);
}

.form-section.hidden {
    opacity: 0;
    transform: translateX(20px);
    pointer-events: none;
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

h2 {
    margin-bottom: 30px; 
    text-align: center; 
    font-size: 32px;
    color: var(--primary-color);
    position: relative;
    transition: var(--transition);
}

h2::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background-color: var(--secondary-color);
    margin: 15px auto;
    border-radius: 2px;
    transition: var(--transition);
}

.form-group {
    margin-bottom: 25px;
    transition: var(--transition);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 25px;
}

.form-row .form-group {
    margin-bottom: 0;
}

label {
    display: block; 
    margin-bottom: 10px; 
    font-weight: 700; 
    color: var(--dark-color);
    font-size: 16px;
    transition: var(--transition);
}

.input-with-icon {
    position: relative;
    transition: var(--transition);
}

.input-with-icon i {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary-color);
    font-size: 18px;
    transition: var(--transition);
}

input {
    width: 100%;
    padding: 16px 50px 16px 20px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    outline: none;
    font-size: 16px;
    background: white;
    color: var(--text-color);
    transition: var(--transition);
}

input::placeholder {
    color: #aaa;
}

input:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    transform: translateY(-2px);
}

.btn {
    width: 100%;
    padding: 18px;
    font-size: 18px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    margin-top: 20px;
    color: white;
    background: var(--button-color);
    transition: var(--transition);
    font-weight: 700;
    box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn:hover {
    background: #c0392b;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
}

.toggle-btn {
    background: none;
    border: none;
    color: var(--secondary-color);
    cursor: pointer;
    font-weight: 700;
    margin-top: 25px;
    text-decoration: none;
    font-size: 16px;
    padding: 12px;
    border-radius: 8px;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.toggle-btn:hover {
    background: rgba(52, 152, 219, 0.1);
    text-decoration: none;
    transform: translateY(-2px);
}

.message {
    text-align: center;
    margin-bottom: 20px;
    padding: 15px;
    border-radius: 10px;
    font-weight: bold;
    font-size: 16px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: var(--transition);
}

.message.error {
    background: rgba(231, 76, 60, 0.1);
    color: #e74c3c;
    border: 1px solid rgba(231, 76, 60, 0.2);
}

.message.success {
    background: rgba(46, 204, 113, 0.1);
    color: #2ecc71;
    border: 1px solid rgba(46, 204, 113, 0.2);
}

.side-image {
    width: 50%;
    background: 
        linear-gradient(rgba(40, 90, 143, 0.8), rgba(53, 122, 189, 0.8)),
        url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80') center/cover no-repeat;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 40px;
    color: white;
    text-align: center;
    position: relative;
}

.side-content {
    max-width: 80%;
    z-index: 2;
}

.logo {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 30px;
    font-size: 2.5rem;
    font-weight: 700;
    color: white;
}

.logo i {
    margin-left: 15px;
    color: var(--secondary-color);
    font-size: 2.2rem;
}

.side-content h1 {
    font-size: 2.2rem;
    margin-bottom: 25px;
    text-shadow: 1px 2px 5px rgba(0,0,0,0.3);
}

.side-content p {
    font-size: 1.1rem;
    margin-bottom: 30px;
    line-height: 1.6;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.2);
}

.features-list {
    list-style: none;
    text-align: right;
    margin-top: 30px;
}

.features-list li {
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    font-size: 1.1rem;
}

.features-list i {
    margin-left: 15px;
    color: var(--secondary-color);
    font-size: 1.3rem;
}

/* تأثيرات إضافية */
@keyframes slideIn {
    from { 
        opacity: 0; 
        transform: translateX(30px) scale(0.95); 
    }
    to { 
        opacity: 1; 
        transform: translateX(0) scale(1); 
    }
}

@keyframes slideOut {
    from { 
        opacity: 1; 
        transform: translateX(0) scale(1); 
    }
    to { 
        opacity: 0; 
        transform: translateX(-30px) scale(0.95); 
    }
}

.form-section.active {
    animation: slideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

.form-section.hidden {
    animation: slideOut 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

.back-home {
    position: absolute;
    top: 25px;
    right: 25px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
    background: rgba(255,255,255,0.2);
    padding: 10px 20px;
    border-radius: 25px;
    backdrop-filter: blur(10px);
    z-index: 10;
}

.back-home:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
}

@media (max-width: 900px){
    .container {
        flex-direction: column;
        margin: 20px;
    }
    .form-section, .side-image {
        width: 100%;
    }
    .form-section {
        padding: 40px 30px;
        min-height: auto;
    }
    .side-image {
        padding: 30px 20px;
        min-height: 300px;
    }
    h2 {
        font-size: 28px;
    }
    input {
        padding: 14px 45px 14px 15px;
    }
    .btn {
        padding: 16px;
        font-size: 16px;
    }
    .form-row {
        grid-template-columns: 1fr;
        gap: 20px;
    }
}

@media (max-width: 480px){
    .form-section {
        padding: 30px 20px;
    }
    h2 {
        font-size: 24px;
        margin-bottom: 20px;
    }
    input {
        padding: 12px 40px 12px 15px;
        font-size: 15px;
    }
    .btn {
        padding: 14px;
        font-size: 15px;
    }
    .side-content h1 {
        font-size: 1.8rem;
    }
    .logo {
        font-size: 2rem;
    }
}

/* تأثيرات تفاعلية إضافية */
.form-group:hover label {
    color: var(--primary-color);
}

.form-group:hover .input-with-icon i {
    color: var(--secondary-color);
    transform: translateY(-50%) scale(1.1);
}

.input-with-icon:hover input {
    border-color: var(--secondary-color);
}

/* انتقال سلس بين النماذج */
.form-transition-enter {
    opacity: 0;
    transform: translateX(30px);
}

.form-transition-enter-active {
    opacity: 1;
    transform: translateX(0);
    transition: all 0.4s ease;
}

.form-transition-exit {
    opacity: 1;
    transform: translateX(0);
}

.form-transition-exit-active {
    opacity: 0;
    transform: translateX(-30px);
    transition: all 0.4s ease;
}
</style>
</head>
<body>

<a href="index.php" class="back-home">
    <i class="fas fa-arrow-right"></i> العودة للرئيسية
</a>

<div class="container">
    <div class="side-image">
        <div class="logo">
            <i class="fas fa-shipping-fast"></i>
            <span>البريد السريع</span>
        </div>
        <div class="side-content">
            <h1>مرحباً بك في خدمة البريد السريع</h1>
            <p>نحن هنا لمساعدتك — إذا واجهت مشكلة لا تتردد في إخبارنا.</p>
            
            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> شحن سريع وآمن</li>
                <li><i class="fas fa-check-circle"></i> تتبع مباشر للشحنات</li>
                <li><i class="fas fa-check-circle"></i> دعم فني متواصل</li>
                <li><i class="fas fa-check-circle"></i> سياسة إرجاع مرنة</li>
            </ul>
        </div>
    </div>

    <div class="form-section active" id="loginForm">
        <h2><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</h2>
        <?php if($login_msg): ?>
            <div class='message error'>
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $login_msg; ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> البريد الإلكتروني</label>
                <div class="input-with-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="login_email" placeholder="أدخل بريدك الإلكتروني" required>
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> كلمة المرور</label>
                <div class="input-with-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="login_password" placeholder="أدخل كلمة المرور" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn">
                <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
            </button>
        </form>
        <button class="toggle-btn" onclick="toggleForms()">
            <i class="fas fa-user-plus"></i> إنشاء حساب جديد
        </button>
    </div> 

    <div class="form-section hidden" id="registerForm">
        <h2><i class="fas fa-user-plus"></i> إنشاء حساب جديد</h2>
        <?php if($register_msg): ?>
            <div class='message <?php echo (strpos($register_msg,'نجاح')!==false?'success':'error'); ?>'>
                <i class="fas <?php echo (strpos($register_msg,'نجاح')!==false?'fa-check-circle':'fa-exclamation-circle'); ?>"></i>
                <?php echo $register_msg; ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-user"></i> الاسم الكامل</label>
                <div class="input-with-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" name="reg_username" placeholder="أدخل اسمك الكامل" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> البريد الإلكتروني</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="reg_email" placeholder="البريد الإلكتروني" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> رقم الهاتف</label>
                    <div class="input-with-icon">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="reg_phone" placeholder="رقم الهاتف" required>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> كلمة المرور</label>
                <div class="input-with-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="reg_password" placeholder="أدخل كلمة المرور" required>
                </div>
            </div>
            
            <button type="submit" name="register" class="btn">
                <i class="fas fa-user-plus"></i> إنشاء الحساب
            </button>
        </form>
        <button class="toggle-btn" onclick="toggleForms()">
            <i class="fas fa-sign-in-alt"></i> العودة لتسجيل الدخول
        </button>
    </div>
</div>

<script>
let isTransitioning = false;

function toggleForms(){
    if (isTransitioning) return;
    
    isTransitioning = true;
    const login = document.getElementById('loginForm');
    const register = document.getElementById('registerForm');
    
    if (login.classList.contains('active')) {
        // الانتقال من تسجيل الدخول إلى إنشاء حساب
        login.classList.remove('active');
        login.classList.add('hidden');
        
        setTimeout(() => {
            register.classList.remove('hidden');
            register.classList.add('active');
            isTransitioning = false;
        }, 400);
    } else {
        // الانتقال من إنشاء حساب إلى تسجيل الدخول
        register.classList.remove('active');
        register.classList.add('hidden');
        
        setTimeout(() => {
            login.classList.remove('hidden');
            login.classList.add('active');
            isTransitioning = false;
        }, 400);
    }
}

// إضافة تأثيرات عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.form-section');
    forms.forEach(form => {
        form.style.opacity = '0';
        form.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            form.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            form.style.opacity = '1';
            form.style.transform = 'translateY(0)';
        }, 100);
    });
});

// تأثيرات للحقول النصية
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
});
</script>

</body>
</html>