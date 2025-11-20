<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: auth.php");
    exit;
}

$host = "localhost";
$dbname = "worldskillsoran";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Connection failed: ".$e->getMessage());
}

// معالجة إرسال الشكوى
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subject'])) {
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    $city = $_POST['city'];
    $type = $_POST['type'];
    $user_id = $_SESSION['user_id'];
    
    try {
        $stmt = $conn->prepare("INSERT INTO complaints (user_id, subject, description, city, type, status, notification_seen) VALUES (?, ?, ?, ?, ?, 'new', 1)");
        $stmt->execute([$user_id, $subject, $description, $city, $type]);
        
        $_SESSION['message'] = "تم إرسال الشكوى بنجاح!";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    } catch(PDOException $e) {
        $_SESSION['message'] = "خطأ في إرسال الشكوى: ".$e->getMessage();
    }
}

// تحديث حالة الإشعار عند النقر عليه
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mark_notification_seen'])) {
    $complaint_id = $_POST['complaint_id'];
    try {
        $stmt = $conn->prepare("UPDATE complaints SET notification_seen = 1 WHERE complaint_id = ? AND user_id = ?");
        $stmt->execute([$complaint_id, $_SESSION['user_id']]);
        echo json_encode(['success' => true]);
        exit;
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit;
    }
}

$user_id = $_SESSION['user_id'];

// جلب الشكاوى
$stmt = $conn->prepare("SELECT complaint_id, subject, status, created_at FROM complaints WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

// جلب الإشعارات غير المقروءة
$notification_stmt = $conn->prepare("SELECT complaint_id, subject, status FROM complaints WHERE user_id = ? AND notification_seen = 0 ORDER BY created_at DESC");
$notification_stmt->execute([$user_id]);
$notifications = $notification_stmt->fetchAll(PDO::FETCH_ASSOC);

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>مساحة العميل - الشكاوى | البريد السريع</title>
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
    background: 
        linear-gradient(rgba(40, 90, 143, 0.9), rgba(53, 122, 189, 0.9)),
        url('https://images.unsplash.com/photo-1556742044-3c52d6e88c62?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
    background-color: var(--light-color);
}

/* Header Styles */
.header {
    display: flex; 
    justify-content: space-between; 
    align-items: center;
    background: var(--primary-color);
    padding: 15px 30px; 
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header .logo { 
    height: 50px; 
}

.header .profile { 
    display: flex; 
    align-items: center; 
    gap: 15px; 
    color: white; 
    font-weight: 600; 
}

.header .profile img { 
    width: 45px; 
    height: 45px; 
    border-radius: 50%; 
    border: 2px solid var(--secondary-color);
}

.notification { 
    position: relative; 
    cursor: pointer; 
    margin-left: 20px; 
}

.notification .dropdown { 
    display: none; 
    position: absolute; 
    top: 45px; 
    right: 0; 
    width: 300px; 
    background: white; 
    color: var(--text-color); 
    border-radius: 12px; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
    max-height: 400px; 
    overflow-y: auto; 
    z-index: 100; 
    border: 1px solid #e0e0e0;
}

.notification .dropdown .item { 
    padding: 15px; 
    border-bottom: 1px solid #eee; 
    transition: var(--transition);
    cursor: pointer;
}

.notification .dropdown .item:hover { 
    background: var(--light-color);
}

.notification .dropdown .item:last-child { 
    border-bottom: none; 
}

.count { 
    position: absolute; 
    top: -8px; 
    right: -8px; 
    background: var(--accent-color); 
    color: white; 
    font-size: 12px; 
    width: 20px; 
    height: 20px; 
    border-radius: 50%; 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    font-weight: bold;
}

.container {
    width: 700px; 
    max-width: 95%;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    overflow: hidden;
    margin: 40px auto;
    padding: 40px;
    transition: var(--transition);
    border: 1px solid rgba(255,255,255,0.2);
}

.container:hover { 
    transform: translateY(-5px);
    box-shadow: 0 25px 70px rgba(0,0,0,0.4);
}

h2 { 
    text-align: center; 
    color: var(--primary-color); 
    margin-bottom: 30px; 
    font-size: 32px;
    position: relative;
}

h2::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background-color: var(--secondary-color);
    margin: 15px auto;
    border-radius: 2px;
}

.form-group { 
    margin-bottom: 25px; 
}

.form-group label { 
    display: block; 
    font-weight: 600; 
    margin-bottom: 10px; 
    color: var(--dark-color); 
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary-color);
    font-size: 18px;
}

.form-group input, 
.form-group textarea,
.form-group select {
    width: 100%; 
    padding: 16px 50px 16px 20px; 
    border: 2px solid #e0e0e0; 
    border-radius: 12px; 
    outline: none; 
    font-size: 16px;
    background: white; 
    color: var(--text-color); 
    transition: var(--transition);
    font-family: "Tajawal", sans-serif;
}

.form-group input:focus, 
.form-group textarea:focus,
.form-group select:focus {
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    transform: translateY(-2px);
}

.form-group select option {
    background: white;
    color: var(--text-color);
    padding: 10px;
}

textarea { 
    min-height: 150px; 
    resize: vertical; 
    line-height: 1.6;
}

.btn {
    width: 100%; 
    padding: 18px; 
    font-size: 18px; 
    border: none; 
    border-radius: 12px;
    background: var(--button-color); 
    color: white; 
    cursor: pointer;
    transition: var(--transition);
    font-weight: 700;
    box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.btn:hover { 
    background: #c0392b;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
}

.btn-secondary {
    background: var(--secondary-color);
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.btn-secondary:hover {
    background: #2980b9;
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
}

.message {
    text-align: center; 
    font-weight: bold; 
    padding: 20px; 
    border-radius: 12px; 
    font-size: 16px; 
    margin-bottom: 25px;
    animation: fadeIn 0.6s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    border: 1px solid;
}

.message.success { 
    background: rgba(46, 204, 113, 0.1); 
    color: #27ae60; 
    border-color: rgba(46, 204, 113, 0.2);
}

.message.error { 
    background: rgba(231, 76, 60, 0.1); 
    color: #c0392b; 
    border-color: rgba(231, 76, 60, 0.2);
}

.complaint-list {
    position: fixed; 
    top: 0; 
    right: -400px; 
    width: 380px; 
    height: 100%; 
    background: white; 
    box-shadow: -2px 0 20px rgba(0,0,0,0.15); 
    transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
    overflow-y: auto; 
    z-index: 200; 
    padding: 30px;
    border-left: 1px solid #e0e0e0;
}

.complaint-list.show { 
    right: 0; 
}

.complaint-list h3 { 
    margin-bottom: 25px; 
    color: var(--primary-color);
    text-align: center;
    border-bottom: 3px solid var(--secondary-color);
    padding-bottom: 15px;
    font-size: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.complaint-item { 
    padding: 20px; 
    border-bottom: 1px solid #eee; 
    background: white;
    border-radius: 12px;
    margin-bottom: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    transition: var(--transition);
    border: 1px solid #f8f9fa;
}

.complaint-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.12);
}

.complaint-item:last-child { 
    border-bottom: none; 
}

.complaint-item strong { 
    display: block; 
    color: var(--primary-color);
    margin-bottom: 12px;
    font-size: 16px;
    line-height: 1.4;
}

.complaint-item span { 
    display: block; 
    font-size: 14px; 
    color: #666; 
    margin-top: 8px; 
    display: flex;
    align-items: center;
    gap: 8px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.status-new {
    background: #e3f2fd;
    color: #1976d2;
    border: 1px solid #bbdefb;
}

.status-in_progress {
    background: #fff3e0;
    color: #f57c00;
    border: 1px solid #ffe0b2;
}

.status-closed {
    background: #e8f5e8;
    color: #388e3c;
    border: 1px solid #c8e6c9;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-15px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(30px); }
    to { opacity: 1; transform: translateX(0); }
}

/* تأثيرات إضافية */
.back-home {
    position: absolute;
    top: 25px;
    left: 25px;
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

/* تحسينات للشاشات المتوسطة */
@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .complaint-list {
        width: 320px;
        padding: 25px;
    }
    
    .container {
        width: 95%;
        padding: 30px 25px;
        margin: 30px auto;
    }
    
    h2 {
        font-size: 28px;
    }
    
    .header {
        padding: 12px 20px;
        height: auto;
        min-height: 100px;
    }
    
    .header .profile {
        flex-direction: column;
        gap: 8px;
        text-align: center;
    }
}

/* تحسينات للشاشات الصغيرة */
@media (max-width: 480px) {
    .container {
        padding: 25px 20px;
        margin: 20px auto;
    }
    
    h2 {
        font-size: 24px;
        margin-bottom: 20px;
    }
    
    .complaint-list {
        width: 280px;
        padding: 20px;
    }
    
    .form-group input, 
    .form-group textarea,
    .form-group select {
        padding: 14px 45px 14px 15px;
        font-size: 15px;
    }
    
    .btn {
        padding: 16px;
        font-size: 16px;
    }
    
    .message {
        padding: 15px;
        font-size: 15px;
    }
}

/* تأثيرات تفاعلية */
.notification:hover .dropdown {
    display: block;
}

.form-group:hover label {
    color: var(--primary-color);
}

.form-group:hover .input-with-icon i {
    color: var(--secondary-color);
}

.complaint-item {
    animation: slideIn 0.4s ease-out;
}

/* نافذة الإشعار */
.notification-window {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.3);
    z-index: 1000;
    max-width: 400px;
    width: 90%;
    text-align: center;
    display: none;
}

.notification-window.show {
    display: block;
    animation: fadeIn 0.3s ease;
}

.notification-window h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
    font-size: 22px;
}

.notification-window p {
    margin-bottom: 25px;
    color: var(--text-color);
    line-height: 1.6;
}

.overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    z-index: 999;
    display: none;
}

.overlay.show {
    display: block;
}
</style>
</head>
<body>

<a href="index.php" class="back-home">
    <i class="fas fa-arrow-right"></i> العودة للرئيسية
</a>

<div class="header">
    <div class="logo">
        <img src="http://localhost/WorldSkillsOranProject/src/logo-ems-algerie-site.png" alt="البريد السريع" style="height: 50px;">
    </div>
    <div style="display:flex; align-items:center;">
        <div class="notification" id="notificationBell">
            <i class="fas fa-bell" style="color: white; font-size: 22px;"></i>
            <div class="count"><?php echo count($notifications); ?></div>
            <div class="dropdown">
                <?php if(count($notifications) === 0): ?>
                    <div class="item">لا توجد إشعارات</div>
                <?php else: ?>
                    <?php foreach($notifications as $notification): ?>
                        <div class="item notification-item" data-id="<?php echo $notification['complaint_id']; ?>">
                            <strong>تم تحديث حالة الشكوى</strong>
                            <p><?php echo htmlspecialchars($notification['subject']); ?></p>
                            <small>الحالة: <?php 
                                echo $notification['status'] == 'new' ? 'جديدة' : 
                                     ($notification['status'] == 'in_progress' ? 'قيد المعالجة' : 'مغلقة'); 
                            ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="profile">
            <img src="http://localhost/WorldSkillsOranProject/src/user.png" alt="Profile">
            <span>مرحبا، <?php echo $_SESSION['username'] ?? 'العميل'; ?></span>
        </div>
    </div>
</div>

<div class="container">
    <button class="btn btn-secondary" id="showComplaintsBtn">
        <i class="fas fa-list"></i> عرض شكاويك
    </button>

    <h2><i class="fas fa-edit"></i> نموذج الشكوى</h2>
    
    <?php if($message): ?>
        <div class="message <?php echo strpos($message, 'خطأ') !== false ? 'error' : 'success'; ?>">
            <i class="fas <?php echo strpos($message, 'خطأ') !== false ? 'fa-exclamation-circle' : 'fa-check-circle'; ?>"></i>
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="subject">
                <i class="fas fa-heading"></i> موضوع الشكوى
            </label>
            <div class="input-with-icon">
                <i class="fas fa-heading"></i>
                <input type="text" name="subject" id="subject" placeholder="مثلاً: تأخير التوصيل" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="city">
                    <i class="fas fa-city"></i> المدينة
                </label>
                <div class="input-with-icon">
                    <i class="fas fa-city"></i>
                    <select name="city" id="city" required>
                        <option value="">اختر المدينة</option>
                        <option value="وهران">وهران</option>
                        <option value="الجزائر">الجزائر</option>
                        <option value="قسنطينة">قسنطينة</option>
                        <option value="عنابة">عنابة</option>
                        <option value="بسكرة">بسكرة</option>
                        <option value="باتنة">باتنة</option>
                        <option value="سطيف">سطيف</option>
                        <option value="تيارت">تيارت</option>
                        <option value="بشار">بشار</option>
                        <option value="أدرار">أدرار</option>
                        <option value="أخرى">أخرى</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="type">
                    <i class="fas fa-tag"></i> نوع الشكوى
                </label>
                <div class="input-with-icon">
                    <i class="fas fa-tag"></i>
                    <select name="type" id="type" required>
                        <option value="">اختر النوع</option>
                        <option value="تأخير التوصيل">تأخير التوصيل</option>
                        <option value="تلف المنتج">تلف المنتج</option>
                        <option value="خطأ في الفاتورة">خطأ في الفاتورة</option>
                        <option value="مشكلة في التتبع">مشكلة في التتبع</option>
                        <option value="خدمة العملاء">خدمة العملاء</option>
                        <option value="شكوى في السعر">شكوى في السعر</option>
                        <option value="مشكلة تقنية">مشكلة تقنية</option>
                        <option value="أخرى">أخرى</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="description">
                <i class="fas fa-file-alt"></i> تفاصيل الشكوى
            </label>
            <div class="input-with-icon">
                <i class="fas fa-file-alt"></i>
                <textarea name="description" id="description" placeholder="صف المشكلة بالتفصيل..." required></textarea>
            </div>
        </div>
        
        <button type="submit" class="btn">
            <i class="fas fa-paper-plane"></i> إرسال الشكوى
        </button>
    </form>
</div>

<div class="complaint-list" id="complaintList">
    <h3><i class="fas fa-history"></i> سجل الشكاوى</h3>
    
    <?php if(count($complaints) === 0): ?>
        <div style="text-align: center; color: #666; padding: 40px 20px;">
            <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd; margin-bottom: 15px; display: block;"></i>
            <p>لا توجد شكاوى بعد.</p>
        </div>
    <?php else: ?>
        <?php foreach($complaints as $c): ?>
            <div class="complaint-item">
                <strong><?php echo htmlspecialchars($c['subject']); ?></strong>
                <span class="status-badge status-<?php echo $c['status']; ?>">
                    <i class="fas fa-circle"></i>
                    <?php 
                    echo $c['status'] == 'new' ? 'جديدة' : 
                         ($c['status'] == 'in_progress' ? 'قيد المعالجة' : 'مغلقة'); 
                    ?>
                </span>
                <span><i class="far fa-clock"></i> <?php echo date('d-m-Y H:i', strtotime($c['created_at'])); ?></span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <button class="btn btn-secondary" id="hideComplaintsBtn" style="margin-top: 25px;">
        <i class="fas fa-times"></i> إغلاق
    </button>
</div>

<!-- نافذة الإشعار -->
<div class="overlay" id="notificationOverlay"></div>
<div class="notification-window" id="notificationWindow">
    <h3><i class="fas fa-bell"></i> إشعار جديد</h3>
    <p>تم تحديث حالة إحدى شكاويك. يرجى التحقق من حالة الشكوى في قائمة الشكاوى.</p>
    <button class="btn" id="closeNotificationBtn">
        <i class="fas fa-check"></i> فهمت
    </button>
</div>

<script>
const showBtn = document.getElementById('showComplaintsBtn');
const hideBtn = document.getElementById('hideComplaintsBtn');
const sidebar = document.getElementById('complaintList');
const notificationBell = document.getElementById('notificationBell');
const notificationWindow = document.getElementById('notificationWindow');
const notificationOverlay = document.getElementById('notificationOverlay');
const closeNotificationBtn = document.getElementById('closeNotificationBtn');

showBtn.addEventListener('click', () => sidebar.classList.add('show'));
hideBtn.addEventListener('click', () => sidebar.classList.remove('show'));

document.addEventListener('click', (e) => {
    if(!sidebar.contains(e.target) && !showBtn.contains(e.target)){
        sidebar.classList.remove('show');
    }
});

sidebar.addEventListener('click', e => e.stopPropagation());

// إضافة تأثيرات للعناصر
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
    
    // تأثيرات للرسائل
    const messages = document.querySelectorAll('.message');
    messages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '1';
            message.style.transform = 'translateY(0)';
        }, 100);
    });
});

// تحسين القائمة المنسدلة للإشعارات
notificationBell.addEventListener('click', function(e) {
    e.stopPropagation();
    const dropdown = this.querySelector('.dropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', function() {
    const dropdowns = document.querySelectorAll('.notification .dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.style.display = 'none';
    });
});

// معالجة النقر على إشعار
document.querySelectorAll('.notification-item').forEach(item => {
    item.addEventListener('click', function() {
        const complaintId = this.getAttribute('data-id');
        
        // إظهار نافذة الإشعار
        notificationWindow.classList.add('show');
        notificationOverlay.classList.add('show');
        
        // تحديث حالة الإشعار على أنه تمت رؤيته
        fetch(window.location.href, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'mark_notification_seen=1&complaint_id=' + complaintId
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // تحديث العداد
                const countElement = document.querySelector('.notification .count');
                let currentCount = parseInt(countElement.textContent);
                if(currentCount > 0) {
                    countElement.textContent = currentCount - 1;
                }
                
                // إزالة الإشعار من القائمة
                this.remove();
                
                // إذا لم يعد هناك إشعارات
                if(document.querySelectorAll('.notification-item').length === 0) {
                    const dropdown = document.querySelector('.notification .dropdown');
                    dropdown.innerHTML = '<div class="item">لا توجد إشعارات</div>';
                }
            }
        })
        .catch(error => console.error('Error:', error));
    });
});

// إغلاق نافذة الإشعار
closeNotificationBtn.addEventListener('click', function() {
    notificationWindow.classList.remove('show');
    notificationOverlay.classList.remove('show');
});

notificationOverlay.addEventListener('click', function() {
    notificationWindow.classList.remove('show');
    this.classList.remove('show');
});
</script>

</body>
</html>