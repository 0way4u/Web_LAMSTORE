<?php

session_start();
require_once 'db.php';

// ****************************************************
// KIỂM TRA ĐĂNG NHẬP VÀ XÁC THỰC ORDER ID
// ****************************************************
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['order_id']) || !filter_var($_GET['order_id'], FILTER_VALIDATE_INT)) {
    // Nếu không có Order ID hợp lệ, chuyển hướng về trang lịch sử
    header('Location: lichsudonhang.php');
    exit();
}

$user_id = $_SESSION['user']['user_id'];
$order_id = (int)$_GET['order_id'];
$order_info = null;
$order_details = [];

// ****************************************************
// TRUY VẤN THÔNG TIN ĐƠN HÀNG VÀ SẢN PHẨM CHI TIẾT
// ****************************************************
try {
    global $conn;

    // 1. Lấy thông tin cơ bản của đơn hàng và thông tin khách hàng
    $sql_order = "SELECT order_id, total_amount, order_date, status, recipient_name, recipient_phone, recipient_address 
                  FROM orders 
                  WHERE order_id = ? AND user_id = ?";
    $stmt_order = $conn->prepare($sql_order);
    $stmt_order->execute([$order_id, $user_id]);
    $order_info = $stmt_order->fetch(PDO::FETCH_ASSOC);

    // Kiểm tra nếu đơn hàng không tồn tại hoặc không thuộc về người dùng
    if (!$order_info) {
        die("Lỗi: Đơn hàng không tồn tại hoặc bạn không có quyền truy cập.");
    }

    // 2. Lấy chi tiết sản phẩm trong đơn hàng
    $sql_details = "SELECT od.quantity, od.price_at_order, p.product_name, p.image_url, p.product_id
                    FROM order_details od
                    JOIN products p ON od.product_id = p.product_id
                    WHERE od.order_id = ?";
    $stmt_details = $conn->prepare($sql_details);
    $stmt_details->execute([$order_id]);
    $order_details = $stmt_details->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi CSDL: " . $e->getMessage());
}

// Hàm chuyển đổi trạng thái tiếng Anh sang tiếng Việt
function getStatusVN($status_en)
{
    switch ($status_en) {
        case 'Pending':
            return 'Đang chờ xử lý';
        case 'Processing':
            return 'Đang đóng gói';
        case 'Delivering':
            return 'Đang giao hàng';
        case 'Completed':
            return 'Đã hoàn tất';
        case 'Cancelled':
            return 'Đã hủy';
        default:
            return $status_en;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết Đơn hàng #<?php echo htmlspecialchars($order_id); ?> - Lâm Store</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/thongtindonhang.css">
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
    <div class="detail-container">
        <h2>📄 Chi tiết Đơn hàng #<?php echo htmlspecialchars($order_info['order_id']); ?></h2>
        <hr>

        <div class="order-summary">
            <h3 class="section-header">Tóm tắt Đơn hàng</h3>
            <p>Mã đơn hàng: <strong>#<?php echo htmlspecialchars($order_info['order_id']); ?></strong></p>
            <p>Ngày đặt: <strong><?php echo date('d/m/Y H:i:s', strtotime($order_info['order_date'])); ?></strong></p>
            <p>Tổng tiền: <strong style="color: #d9534f; font-size: 1.3em;"><?php echo number_format($order_info['total_amount']); ?>đ</strong></p>
            <p>Trạng thái:
                <span class="status-badge status-<?php echo htmlspecialchars($order_info['status']); ?>">
                    <?php echo getStatusVN($order_info['status']); ?>
                </span>
            </p>
        </div>

        <div class="customer-info">
            <h3 class="section-header">Thông tin Khách hàng & Giao hàng</h3>
            <p>Người nhận: <strong><?php echo htmlspecialchars($order_info['recipient_name']); ?></strong></p>
            <p>Số điện thoại: <strong><?php echo htmlspecialchars($order_info['recipient_phone']); ?></strong></p>
            <p>Địa chỉ giao hàng: <?php echo htmlspecialchars($order_info['recipient_address']); ?></p>
        </div>

        <div class="order-products">
            <h3 class="section-header">Danh sách Sản phẩm</h3>
            <table class="order-details-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Giá (tại thời điểm đặt)</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_recalc = 0;
                    foreach ($order_details as $item):
                        $subtotal = $item['quantity'] * $item['price_at_order'];
                        $total_recalc += $subtotal;
                    ?>
                        <tr>
                            <td>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="product-image">
                                <a href="chi_tiet_san_pham.php?id=<?php echo htmlspecialchars($item['product_id']); ?>" style="text-decoration: none; color: #333; font-weight: bold;">
                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                </a>
                            </td>
                            <td><?php echo number_format($item['price_at_order']); ?>đ</td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td><?php echo number_format($subtotal); ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-footer">
                Tổng cộng Đơn hàng: <strong style="color: #d9534f;"><?php echo number_format($total_recalc); ?>đ</strong>
                <?php if ($total_recalc != $order_info['total_amount']): ?>
                    <p style="font-size: 0.8em; color: red;">(Lưu ý: Có sự chênh lệch nhỏ về tổng tiền so với CSDL)</p>
                <?php endif; ?>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="lichsudonhang.php" class="btn">Quay lại Lịch sử Đơn hàng</a>
        </div>

    </div>
</body>

</html>