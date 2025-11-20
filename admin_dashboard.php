<?php
session_start();

// Protect admin dashboard
if(!isset($_SESSION['admin_id'])){
    die(" الوصول مرفوض! يجب تسجيل الدخول كمشرف.<br><a href='../admin_auth.php'>العودة</a>");
}

// DATABASE CONNECTION
$host = "localhost";
$dbname = "worldskillsoran";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Database Error: " . $e->getMessage());
}

// Handle actions (delete, update status)
if(isset($_POST['action'])) {
    $action = $_POST['action'];
    $complaint_id = $_POST['complaint_id'] ?? null;
    
    if($complaint_id) {
        switch($action) {
            case 'delete':
                $stmt = $conn->prepare("DELETE FROM complaints WHERE complaint_id = ?");
                $stmt->execute([$complaint_id]);
                $message = "تم حذف الشكوى بنجاح";
                break;
                
            case 'update_status':
                $new_status = $_POST['status'] ?? '';
                if(in_array($new_status, ['new', 'in_progress', 'closed'])) {
                    $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE complaint_id = ?");
                    $stmt->execute([$new_status, $complaint_id]);
                    $message = "تم تحديث حالة الشكوى بنجاح";
                }
                break;
        }
    }
}

// Build filter query
$where_conditions = [];
$params = [];

// Date filter
if(!empty($_GET['start_date'])) {
    $where_conditions[] = "DATE(created_at) >= ?";
    $params[] = $_GET['start_date'];
}

if(!empty($_GET['end_date'])) {
    $where_conditions[] = "DATE(created_at) <= ?";
    $params[] = $_GET['end_date'];
}

// City filter
if(!empty($_GET['city'])) {
    $where_conditions[] = "city = ?";
    $params[] = $_GET['city'];
}

// Type filter
if(!empty($_GET['type'])) {
    $where_conditions[] = "type = ?";
    $params[] = $_GET['type'];
}

// Status filter
if(!empty($_GET['status'])) {
    $where_conditions[] = "status = ?";
    $params[] = $_GET['status'];
}

// Build final query
$where_sql = "";
if(!empty($where_conditions)) {
    $where_sql = "WHERE " . implode(" AND ", $where_conditions);
}

// Fetch complaints with filters
$query = "SELECT c.*, u.username, u.email 
          FROM complaints c 
          LEFT JOIN users u ON c.user_id = u.user_id 
          $where_sql 
          ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch stats
$total      = $conn->query("SELECT COUNT(*) FROM complaints")->fetchColumn();
$new        = $conn->query("SELECT COUNT(*) FROM complaints WHERE status='new'")->fetchColumn();
$progress   = $conn->query("SELECT COUNT(*) FROM complaints WHERE status='in_progress'")->fetchColumn();
$closed     = $conn->query("SELECT COUNT(*) FROM complaints WHERE status='closed'")->fetchColumn();
$users      = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Get filter options
$cities = $conn->query("SELECT DISTINCT city FROM complaints WHERE city IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
$types = $conn->query("SELECT DISTINCT type FROM complaints WHERE type IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم - إدارة الشكاوى</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap">

<style>
:root {
    --primary-color: #1e3c72;
    --secondary-color: #2a5298;
    --accent-color: #e74c3c;
    --success-color: #2ecc71;
    --warning-color: #f39c12;
    --light-color: #f4f6fa;
    --dark-color: #2c3e50;
    --text-color: #333;
    --transition: all 0.3s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Tajawal", sans-serif;
    background: var(--light-color);
    color: var(--text-color);
    line-height: 1.6;
}

/* Top Header */
.header {
    background: var(--primary-color);
    padding: 15px 20px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.header .title {
    font-size: 1.5rem;
    font-weight: 700;
}

/* Stats Container */
.stats-container {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    padding: 20px;
    justify-content: center;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 16px;
    width: 220px;
    position: relative;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: var(--transition);
    cursor: pointer;
    text-align: center;
    border-top: 4px solid var(--primary-color);
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.card h3 {
    font-size: 32px;
    margin-bottom: 8px;
    color: var(--primary-color);
}

.card p {
    margin: 0;
    color: #666;
    font-weight: 600;
}

.card i {
    font-size: 2rem;
    color: var(--secondary-color);
    margin-bottom: 15px;
}

/* Filters Section */
.filters-section {
    background: white;
    margin: 20px;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.filters-section h3 {
    margin-bottom: 20px;
    color: var(--primary-color);
    display: flex;
    align-items: center;
    gap: 10px;
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-group label {
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--dark-color);
}

.filter-group select,
.filter-group input {
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: var(--transition);
}

.filter-group select:focus,
.filter-group input:focus {
    border-color: var(--secondary-color);
    outline: none;
    box-shadow: 0 0 0 2px rgba(42, 82, 152, 0.1);
}

.filter-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: var(--primary-color);
    color: white;
}

.btn-primary:hover {
    background: var(--secondary-color);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}

/* Table Box */
.table-box {
    margin: 20px;
    background: white;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.table-box h3 {
    margin-bottom: 20px;
    color: var(--primary-color);
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    min-width: 800px;
}

table thead {
    background: var(--primary-color);
    color: white;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #e0e0e0;
    text-align: right;
}

th {
    font-weight: 600;
}

tr:hover td {
    background: #f8f9fa;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.status-new {
    background: #e3f2fd;
    color: #1976d2;
}

.status-in_progress {
    background: #fff3e0;
    color: #f57c00;
}

.status-closed {
    background: #e8f5e8;
    color: #388e3c;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.action-btn {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-edit {
    background: #3498db;
    color: white;
}

.btn-edit:hover {
    background: #2980b9;
}

.btn-delete {
    background: var(--accent-color);
    color: white;
}

.btn-delete:hover {
    background: #c0392b;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: white;
    padding: 30px;
    border-radius: 16px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.modal-header h3 {
    color: var(--primary-color);
    margin: 0;
}

.close-modal {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #777;
}

.close-modal:hover {
    color: var(--accent-color);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

.form-group select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.modal-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

/* Message */
.message {
    padding: 15px;
    margin: 20px;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
}

.message.success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.message.error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Logout Button */
.logout {
    background: var(--accent-color);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
}

.logout:hover {
    background: #c0392c;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .stats-container {
        justify-content: center;
    }
    
    .card {
        width: 100%;
        max-width: 300px;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<div class="header">
    <div class="title">
        <i class="fas fa-tachometer-alt"></i>
        لوحة تحكم المشرف
    </div>
    <div>
        <i class="fas fa-user"></i>
        مرحباً <b><?= $_SESSION['admin_name'] ?></b>
        &nbsp; | &nbsp;
        <a class="logout" href="admin_logout.php">
            <i class="fas fa-sign-out-alt"></i>
            تسجيل الخروج
        </a>
    </div>
</div>

<?php if(isset($message)): ?>
<div class="message success">
    <i class="fas fa-check-circle"></i>
    <?= $message ?>
</div>
<?php endif; ?>

<div class="stats-container">
    <div class="card">
        <i class="fas fa-file-alt"></i>
        <h3><?= $total ?></h3>
        <p>إجمالي الشكاوى</p>
    </div>

    <div class="card">
        <i class="fas fa-plus-circle"></i>
        <h3><?= $new ?></h3>
        <p>شكاوى جديدة</p>
    </div>

    <div class="card">
        <i class="fas fa-spinner"></i>
        <h3><?= $progress ?></h3>
        <p>قيد المعالجة</p>
    </div>

    <div class="card">
        <i class="fas fa-check-circle"></i>
        <h3><?= $closed ?></h3>
        <p>مغلقة</p>
    </div>

    <div class="card">
        <i class="fas fa-users"></i>
        <h3><?= $users ?></h3>
        <p>عدد المستخدمين</p>
    </div>
</div>

<div class="filters-section">
    <h3><i class="fas fa-filter"></i> تصفية الشكاوى</h3>
    
    <form method="GET" id="filterForm">
        <div class="filters-grid">
            <div class="filter-group">
                <label>من تاريخ</label>
                <input type="date" name="start_date" value="<?= $_GET['start_date'] ?? '' ?>">
            </div>
            
            <div class="filter-group">
                <label>إلى تاريخ</label>
                <input type="date" name="end_date" value="<?= $_GET['end_date'] ?? '' ?>">
            </div>
            
            <div class="filter-group">
                <label>المدينة</label>
                <select name="city">
                    <option value="">جميع المدن</option>
                    <?php foreach($cities as $city): ?>
                        <option value="<?= $city ?>" <?= ($_GET['city'] ?? '') == $city ? 'selected' : '' ?>>
                            <?= $city ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label>نوع الشكوى</label>
                <select name="type">
                    <option value="">جميع الأنواع</option>
                    <?php foreach($types as $type): ?>
                        <option value="<?= $type ?>" <?= ($_GET['type'] ?? '') == $type ? 'selected' : '' ?>>
                            <?= $type ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label>الحالة</label>
                <select name="status">
                    <option value="">جميع الحالات</option>
                    <option value="new" <?= ($_GET['status'] ?? '') == 'new' ? 'selected' : '' ?>>جديدة</option>
                    <option value="in_progress" <?= ($_GET['status'] ?? '') == 'in_progress' ? 'selected' : '' ?>>قيد المعالجة</option>
                    <option value="closed" <?= ($_GET['status'] ?? '') == 'closed' ? 'selected' : '' ?>>مغلقة</option>
                </select>
            </div>
        </div>
        
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i>
                تطبيق التصفية
            </button>
            <button type="button" class="btn btn-secondary" onclick="clearFilters()">
                <i class="fas fa-times"></i>
                مسح الكل
            </button>
        </div>
    </form>
</div>

<div class="table-box">
    <h3><i class="fas fa-list"></i> قائمة الشكاوى (<?= count($complaints) ?>)</h3>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>رقم الشكوى</th>
                    <th>الموضوع</th>
                    <th>المستخدم</th>
                    <th>المدينة</th>
                    <th>النوع</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
            <?php if(empty($complaints)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px;">
                        <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd; margin-bottom: 15px; display: block;"></i>
                        لا توجد شكاوى تطابق معايير التصفية
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach($complaints as $row): ?>
                <tr>
                    <td><?= $row['complaint_id'] ?></td>
                    <td><?= htmlspecialchars($row['subject']) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?><br><small><?= $row['email'] ?></small></td>
                    <td><?= $row['city'] ?? 'غير محدد' ?></td>
                    <td><?= $row['type'] ?? 'غير محدد' ?></td>
                    <td>
                        <span class="status-badge status-<?= $row['status'] ?>">
                            <?= $row['status'] == 'new' ? 'جديدة' : 
                                ($row['status'] == 'in_progress' ? 'قيد المعالجة' : 'مغلقة') ?>
                        </span>
                    </td>
                    <td><?= date('Y-m-d', strtotime($row['created_at'])) ?></td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn btn-edit" onclick="openEditModal(<?= $row['complaint_id'] ?>, '<?= $row['status'] ?>')">
                                <i class="fas fa-edit"></i>
                                تعديل
                            </button>
                            <button class="action-btn btn-delete" onclick="confirmDelete(<?= $row['complaint_id'] ?>)">
                                <i class="fas fa-trash"></i>
                                حذف
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Status Modal -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> تحديث حالة الشكوى</h3>
            <button class="close-modal" onclick="closeEditModal()">&times;</button>
        </div>
        <form method="POST" id="editForm">
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="complaint_id" id="edit_complaint_id">
            
            <div class="form-group">
                <label>الحالة الجديدة</label>
                <select name="status" id="edit_status" required>
                    <option value="new">جديدة</option>
                    <option value="in_progress">قيد المعالجة</option>
                    <option value="closed">مغلقة</option>
                </select>
            </div>
            
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-exclamation-triangle"></i> تأكيد الحذف</h3>
            <button class="close-modal" onclick="closeDeleteModal()">&times;</button>
        </div>
        <p>هل أنت متأكد من أنك تريد حذف هذه الشكوى؟ هذا الإجراء لا يمكن التراجع عنه.</p>
        <form method="POST" id="deleteForm">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="complaint_id" id="delete_complaint_id">
            
            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">إلغاء</button>
                <button type="submit" class="btn btn-delete">نعم، احذف</button>
            </div>
        </form>
    </div>
</div>

<script>
function clearFilters() {
    document.getElementById('filterForm').reset();
    window.location.href = window.location.pathname;
}

function openEditModal(complaintId, currentStatus) {
    document.getElementById('edit_complaint_id').value = complaintId;
    document.getElementById('edit_status').value = currentStatus;
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function confirmDelete(complaintId) {
    document.getElementById('delete_complaint_id').value = complaintId;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

// Close modals when clicking outside
window.onclick = function(event) {
    const editModal = document.getElementById('editModal');
    const deleteModal = document.getElementById('deleteModal');
    
    if (event.target === editModal) {
        closeEditModal();
    }
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
}
</script>

</body>
</html>