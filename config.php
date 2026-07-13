<?php
// بدء الجلسة فقط إذا لم تكن قد بدأت بالفعل
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// إعدادات الاتصال بقاعدة البيانات
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'pharmacy_db');

// محاولة الاتصال بقاعدة البيانات
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// التحقق من الاتصال
if($conn === false){
    die("خطأ في الاتصال: " . mysqli_connect_error());
}

// تعيين الترميز إلى UTF-8 للدعم العربي
mysqli_set_charset($conn, "utf8");

// التحقق من تسجيل الدخول
function checkLogin() {
    if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
        header("location: login.php");
        exit;
    }
}

// دالة تسجيل الدخول المبسطة
function login($username, $password) {
    global $conn;
    
    // استخدام كلمة مرور بسيطة للتحقق
    if($username === "admin" && $password === "admin123"){
        $_SESSION["loggedin"] = true;
        $_SESSION["id"] = 1;
        $_SESSION["username"] = $username;
        return true;
    } else {
        return false;
    }
}

// دالة للحصول على إحصائيات النظام
function getSystemStats() {
    global $conn;
    
    $stats = array();
    
    // عدد الأدوية
    $sql = "SELECT COUNT(*) as total FROM medicines";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $stats['total_medicines'] = $row['total'];
    
    // الأدوية المنخفضة الكمية (أقل من 20)
    $sql = "SELECT COUNT(*) as total FROM medicines WHERE quantity < 20";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $stats['low_stock'] = $row['total'];
    
    // الأدوية المنتهية الصلاحية
    $sql = "SELECT COUNT(*) as total FROM medicines WHERE expiry_date < CURDATE()";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $stats['expired_medicines'] = $row['total'];
    
    // إجمالي قيمة المخزون
    $sql = "SELECT SUM(quantity * price) as total FROM medicines";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $stats['total_value'] = $row['total'] ? round($row['total'], 2) : 0;
    
    return $stats;
}
?>