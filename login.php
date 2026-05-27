<?php
session_start();

// 1. KẾT NỐI CSDL
// Thay đổi thông tin kết nối nếu cần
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
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    // Lấy trạng thái của checkbox Admin
    $is_admin_attempt = isset($_POST['is_admin']) ? true : false;

    if (empty($username) || empty($password)) {
        $message = '<div class="alert error">Vui lòng điền đầy đủ tên đăng nhập và mật khẩu.</div>';
    } else {
        try {
            $pdo = new PDO($dsn, $user, $pass, $options);

            // 2. TÌM NGƯỜI DÙNG
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user) {

                // 💡 ĐÃ SỬA: KIỂM TRA MẬT KHẨU AN TOÀN bằng password_verify
                if (password_verify($password, $user['password_hash'])) {

                    // 💡 ĐÃ SỬA: KIỂM TRA VAI TRÒ DỰA TRÊN CSDL (cột 'role')
                    $is_admin_user = ($user['role'] === 'admin');

                    // Logic kiểm tra Đăng nhập Admin
                    if ($is_admin_attempt && !$is_admin_user) {
                        // Người dùng thường cố gắng đăng nhập Admin
                        $message = '<div class="alert error">Bạn không có quyền truy cập Admin.</div>';
                    } elseif (!$is_admin_attempt && $is_admin_user) {
                        // Admin đăng nhập mà không chọn checkbox Admin (Tùy chọn: Có thể cho phép)
                        // Giữ nguyên kiểm tra nghiêm ngặt:
                        $message = '<div class="alert error">Admin nên đăng nhập qua giao diện Admin (vui lòng chọn ô Admin).</div>';
                    } else {
                        // Đăng nhập thành công, vai trò khớp với mong muốn

                        // 4. THÀNH CÔNG -> TẠO SESSION VÀ XỬ LÝ CHUYỂN HƯỚNG
                        $_SESSION['user'] = [
                            'user_id' => $user['user_id'],
                            'username' => $user['username'],
                            'role' => $user['role'] // Lưu vai trò thực tế
                        ];

                        // === SCRIPT CHUYỂN HƯỚNG SAU ĐĂNG NHẬP (ĐÃ CẬP NHẬT) ===
                        $redirect_url = 'index.php'; // Mặc định là trang chủ

                        // Kiểm tra xem có URL đích đã lưu trong Session không
                        if (isset($_SESSION['redirect_to'])) {
                            // Nếu có, sử dụng URL đã lưu
                            $redirect_url = $_SESSION['redirect_to'];
                            // Xóa biến session sau khi sử dụng
                            unset($_SESSION['redirect_to']);
                        }

                        // Chuyển hướng về trang mong muốn (hoặc trang chủ)
                        header('Location: ' . $redirect_url);
                        exit;
                        // === END SCRIPT CHUYỂN HƯỚNG ===
                    }
                } else {
                    $message = '<div class="alert error">Tên đăng nhập hoặc mật khẩu không đúng.</div>';
                }
            } else {
                $message = '<div class="alert error">Tên đăng nhập không tồn tại.</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert error">Lỗi kết nối CSDL: ' . $e->getMessage() . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Lâm Store</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/login.css">
</head>

<body>

    <div class="login-container">
        <h2>Đăng nhập vào Lâm Store</h2>
        <?php echo $message; // Hiển thị thông báo lỗi/thành công 
        ?>

        <form class="login-form" method="POST">
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>

            <div class="admin-check">
                <input type="checkbox" id="is_admin" name="is_admin">
                <label for="is_admin">Đăng nhập với vai trò Admin</label>
            </div>

            <button type="submit">Đăng nhập</button>
        </form>

        <div class="register-link">
            Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
        </div>
    </div>

</body>

</html>