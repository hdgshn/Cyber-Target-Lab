<?php
// --- 1. إعدادات الاتصال والإنشاء التلقائي ---
$host = "localhost";
$user = "root";
$pass = ""; // في XAMPP الباسوورد الافتراضي فارغ

// الاتصال الأولي لإنشاء قاعدة البيانات
$conn = mysqli_connect($host, $user, $pass);
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS cyber_lab");
mysqli_select_db($conn, "cyber_lab");

// إنشاء الجدول تلقائياً إذا لم يكن موجوداً
$table_sql = "CREATE TABLE IF NOT EXISTS members (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(100),
    email VARCHAR(100),
    privilege VARCHAR(20),
    bio TEXT
)";
mysqli_query($conn, $table_sql);

// إضافة بيانات وهمية إذا كان الجدول فارغاً
$check_empty = mysqli_query($conn, "SELECT id FROM members LIMIT 1");
if (mysqli_num_rows($check_empty) == 0) {
    $insert_sql = "INSERT INTO members (username, password, email, privilege, bio) VALUES 
    ('admin_main', 'P@ssw0rd2026_Secure', 'admin@cyber-target.net', 'SuperAdmin', 'System creator and lead developer.'),
    ('fady_hacker', 'king_of_minya_2026', 'fady@cyber-target.net', 'Security', 'Cyber security student from Minya.'),
    ('sarah_hr', 'sarah_hr_99', 'hr@cyber-target.net', 'HR', 'Human resources manager.'),
    ('support_tech', 'tech_support_v2', 'support@cyber-target.net', 'Support', 'Technical support team leader.'),
    ('guest_user', '12345678', 'guest@gmail.com', 'User', 'Just a visitor looking around.')";
    mysqli_query($conn, $insert_sql);
}

// --- 2. منطق الثغرة (SQL Injection) ---
$user_id = isset($_GET['id']) ? $_GET['id'] : 1; 
// الثغرة: يتم وضع المتغير مباشرة في الاستعلام
$query = "SELECT * FROM members WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Cyber Target | Internal Portal</title>
    <style>
        /* --- 3. تصميم الموقع (CSS) --- */
        body {
            background-color: #0d1117;
            color: #c9d1d9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .header {
            width: 100%;
            background-color: #161b22;
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid #238636;
            box-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }
        .header h1 { color: #238636; margin: 0; font-size: 24px; letter-spacing: 2px; }
        .container { margin-top: 50px; width: 90%; max-width: 500px; }
        .card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.7);
            position: relative;
        }
        .card h2 { color: #58a6ff; border-bottom: 1px solid #30363d; padding-bottom: 10px; }
        .info-row { margin: 15px 0; font-size: 16px; }
        .info-row strong { color: #238636; margin-right: 10px; }
        .footer-id {
            position: absolute;
            bottom: 10px;
            right: 15px;
            font-size: 10px;
            color: #484f58;
        }
        .alert { color: #f85149; background: rgba(248, 81, 73, 0.1); padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>SECURE CORPORATE DATABASE</h1>
    </div>

    <div class="container">
        <?php if ($user_data): ?>
            <div class="card">
                <h2>User Profile</h2>
                <div class="info-row"><strong>Username:</strong> <?php echo $user_data['username']; ?></div>
                <div class="info-row"><strong>Email:</strong> <?php echo $user_data['email']; ?></div>
                <div class="info-row"><strong>Permission:</strong> <?php echo $user_data['privilege']; ?></div>
                <div class="info-row"><strong>Bio:</strong> <?php echo $user_data['bio']; ?></div>
                <div class="footer-id">System Trace ID: <?php echo $user_data['id']; ?></div>
            </div>
        <?php else: ?>
            <div class="card">
                <p class="alert">ACCESS ERROR: User not found in the encrypted mainframe.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
