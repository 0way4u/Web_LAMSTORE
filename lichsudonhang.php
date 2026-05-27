<?php
session_start();
require_once 'db.php'; // Đảm bảo file này chứa kết nối PDO ($conn)

// ****************************************************
// KIỂM TRA ĐĂNG NHẬP
// ****************************************************
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user']['user_id'];
$orders = [];
$message = '';

// Hàm chuyển đổi trạng thái tiếng Anh sang tiếng Việt (Được lấy từ chitietdonhang.php để đồng bộ)
function getStatusVN($status_en) {
    switch ($status_en) {
        case 'Pending': return 'Đang chờ xử lý';
        case 'Processing': return 'Đang đóng gói';
        case 'Delivering': return 'Đang giao hàng';
        case 'Completed': return 'Đã hoàn tất';
        case 'Cancelled': return 'Đã hủy';
        default: return $status_en;
    }
}

// ****************************************************
// TRUY VẤN LỊCH SỬ ĐƠN HÀNG
// ****************************************************
try {
    global $conn;
    
    // Lấy tất cả đơn hàng của user hiện tại, sắp xếp theo ngày mới nhất
    $sql = "SELECT order_id, order_date, total_amount, status, recipient_name, recipient_phone
            FROM orders 
            WHERE user_id = ? 
            ORDER BY order_date DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($orders)) {
        $message = '<div class="alert info">Bạn chưa có đơn hàng nào.</div>';
    }

} catch (PDOException $e) {
    $message = '<div class="alert error">Lỗi CSDL khi lấy đơn hàng: ' . $e->getMessage() . '</div>';
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử Đơn hàng - Lâm Store</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/lichsudonhang.css">
    
</head>

<body>

    <header>
        <div class="logo">Lâm Store</div>
        <div class="search-bar">
            <input type="text" placeholder="Tìm sản phẩm...">
        </div>
        <div class="nav-right">
            <?php if (isset($_SESSION['user'])): ?>
                <img src="../img_LamStore/user.png" alt="login" title="login">
                <span>Xin chào, <b><?php echo htmlspecialchars($_SESSION['user']['username']); ?></b></span>
                <a href="logout.php" style="margin-left:10px; color:red;">Đăng xuất</a>
                
              

            <?php else: ?>
                <img src="../img_LamStore/user.png" alt="login" title="login">
                <a href="login.php">Đăng nhập</a>
            <?php endif; ?>
            
            <img src="../img_LamStore/cart.png" alt="store" title="giỏ hàng" style="margin-left: 15px;">
            <a href="giohang.php">Giỏ hàng</a>
        </div>
    </header>

    <nav>
        <img src="../img_LamStore/house.png" alt=""><a href="index.php">Trang chủ</a>
        <img src="../img_LamStore/mobile.png" alt=""><a href="dienthoai.php">Điện thoại</a>
        <img src="../img_LamStore/airpod.png" alt=""><a href="airpod.php">Airpod</a>
        <img src="../img_LamStore/laptop.png" alt=""><a href="laptop.php">Laptop</a>
        <img src="../img_LamStore/pencil.png" alt=""><a href="phukien.php">Phụ kiện</a>
        <img src="../img_LamStore/watch.png" alt=""><a href="dongho.php">Đồng hồ</a>
    </nav>
    <div class="history-container">
        <h2>🧾 Lịch sử Đơn hàng của bạn</h2>
        <hr>
        
        <?php echo $message; ?>

        <?php if (!empty($orders)): ?>
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Mã Đơn hàng</th>
                        <th>Ngày Đặt</th>
                        <th>Tổng tiền</th>
                        <th>Người nhận</th>
                        <th>Trạng thái</th>
                        <th>Chi tiết</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($order['order_id']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($order['order_date'])); ?></td>
                            <td><strong style="color: #d9534f;"><?php echo number_format($order['total_amount']); ?>đ</strong></td>
                            <td><?php echo htmlspecialchars($order['recipient_name']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo htmlspecialchars($order['status']); ?>">
                                    <?php echo getStatusVN($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="thongtindonhang.php?order_id=<?php echo htmlspecialchars($order['order_id']); ?>" class="btn-detail">
                                    Xem chi tiết
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div style="text-align: center; margin-top: 30px;">
            <a href="index.php" class="btn" style="background-color: #00bcd4;">Quay lại Trang chủ</a>
        </div>
    </div>
</body>
</html>