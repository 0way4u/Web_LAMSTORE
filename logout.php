<?php
// 1. Bắt đầu hoặc tiếp tục session
session_start();

// 2. Hủy bỏ tất cả các biến session đã lưu
$_SESSION = array();

// 3. Nếu muốn xóa cookie session, bạn có thể thêm đoạn này (tùy chọn nhưng nên có)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// 4. Cuối cùng, hủy phiên làm việc
session_destroy();

// 5. CHUYỂN HƯỚNG VỀ TRANG CHỦ (index.php)
header("Location: index.php");
exit; // Đảm bảo không có mã nào được thực thi sau khi chuyển hướng
