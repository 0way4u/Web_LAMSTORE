<?php
session_start();

// 1. KẾT NỐI CSDL
// Thay đổi thông tin kết nối nếu cần thiết
$host = 'localhost';
$db   = 'web_dth'; // Tên database đã tạo
$user = 'root';     // Tên người dùng database
$pass = '123456';         // Mật khẩu database
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');

    // ✅ FIX: LUÔN SET ROLE MẶC ĐỊNH LÀ 'user' (KHÔNG CHO USER TỰ CHỌN)
    $role = 'user';

    // 2. KIỂM TRA DỮ LIỆU ĐẦU VÀO
    if (empty($username) || empty($password) || empty($confirm_password) || empty($email)) {
        $message = '<div class="alert error">Vui lòng điền đầy đủ các trường bắt buộc (Tên đăng nhập, Mật khẩu, Email).</div>';
    } elseif ($password !== $confirm_password) {
        $message = '<div class="alert error">Xác nhận mật khẩu không khớp.</div>';
    } elseif (strlen($password) < 6) {
        $message = '<div class="alert error">Mật khẩu phải có ít nhất 6 ký tự.</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert error">Địa chỉ email không hợp lệ.</div>';
    } else {
        try {
            $pdo = new PDO($dsn, $user, $pass, $options);

            // 3. KIỂM TRA TÊN ĐĂNG NHẬP HOẶC EMAIL ĐÃ TỒN TẠI CHƯA
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);

            if ($stmt->fetch()) {
                $message = '<div class="alert error">Tên đăng nhập hoặc Email đã tồn tại trong hệ thống.</div>';
            } else {
                // 4. BĂM MẬT KHẨU BẰNG PHƯƠNG PHÁP AN TOÀN (Bcrypt)
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // 💡 THAY ĐỔI 2: CHÈN THÊM VAI TRÒ (ROLE) VÀO CSDL
                $sql = "INSERT INTO users (username, password_hash, email, full_name, role) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                // Thêm biến $role vào cuối mảng execute
                $stmt->execute([$username, $password_hash, $email, $full_name, $role]);

                $message = '<div class="alert success">Đăng ký thành công! Bạn có thể <a href="login.php">Đăng nhập</a> ngay bây giờ.</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert error">Lỗi hệ thống, không thể đăng ký: ' . $e->getMessage() . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Tài khoản - Lâm Store</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/register.css">
</head>

<body>

    <div class="register-container">
        <h2>Tạo tài khoản Lâm Store</h2>
        <?php echo $message; // Hiển thị thông báo lỗi/thành công 
        ?>

        <form class="register-form" method="POST">
            <input type="text" name="username" placeholder="Tên đăng nhập *" required>
            <input type="text" name="email" placeholder="Địa chỉ Email *" required>
            <input type="text" name="full_name" placeholder="Họ và Tên">
            <input type="password" name="password" placeholder="Mật khẩu (ít nhất 6 ký tự) *" required>
            <input type="password" name="confirm_password" placeholder="Xác nhận Mật khẩu *" required>

            <!-- ✅ FIX: XÓA CHECKBOX ADMIN - KHÔNG CHO USER TỰ CHỌN VAI TRÒ -->

            <button type="submit">Đăng ký</button>
        </form>

        <div class="login-link">
            Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a>
        </div>
    </div>

</body>

</html>