<?php
session_start();
require_once 'db.php';

// ****************************************************
// 1. KIỂM TRA ĐĂNG NHẬP (BẮT BUỘC)
// ****************************************************
if (!isset($_SESSION['user'])) {
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

// Kiểm tra giỏ hàng có rỗng không
if (empty($_SESSION['cart'])) {
    $_SESSION['message'] = '<div class="alert error">Giỏ hàng của bạn đang trống!</div>';
    header('Location: giohang.php');
    exit();
}

// ****************************************************
// 2. TRUY VẤN THÔNG TIN KHÁCH HÀNG ĐÃ LƯU
// ****************************************************
$user_id = $_SESSION['user']['user_id'];
$user_data = [];

try {
    global $conn;

    $stmt = $conn->prepare("SELECT full_name FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC);

    $default_name = $user_data['full_name'] ?? '';
} catch (PDOException $e) {
    die("Lỗi CSDL khi truy vấn thông tin người dùng: " . $e->getMessage());
}

// ****************************************************
// 3. XỬ LÝ KHI NGƯỜI DÙNG NHẤN NÚT ĐẶT HÀNG
// ****************************************************
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $recipient_name = trim($_POST['recipient_name'] ?? '');
    $recipient_phone = trim($_POST['recipient_phone'] ?? '');
    $recipient_address = trim($_POST['recipient_address'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? 'COD');

    if (empty($recipient_name) || empty($recipient_phone) || empty($recipient_address)) {
        $message = '<div class="alert error">Vui lòng điền đầy đủ Tên, SĐT và Địa chỉ nhận hàng.</div>';
    } else {
        try {
            global $conn;

            // ✅ 1. TÍNH TỔNG TIỀN TỪ GIỎ HÀNG
            $cart_items = $_SESSION['cart'];
            $product_ids = array_keys($cart_items);
            $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';

            $sql_products = "SELECT product_id, price FROM products WHERE product_id IN ($placeholders)";
            $stmt_products = $conn->prepare($sql_products);
            $stmt_products->execute($product_ids);
            $products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);

            $total_amount = 0;
            $order_details_data = [];

            foreach ($products as $product) {
                $product_id = $product['product_id'];
                $price = $product['price'];
                $quantity = $cart_items[$product_id]['quantity'];
                $subtotal = $price * $quantity;
                $total_amount += $subtotal;

                $order_details_data[] = [
                    'product_id' => $product_id,
                    'quantity' => $quantity,
                    'price_at_order' => $price
                ];
            }

            // ✅ 2. LƯU ĐƠN HÀNG VÀO BẢNG orders
            // ✅ FIX: Chỉ dùng các cột có thực trong bảng
            $order_date = date('Y-m-d H:i:s');
            $status = 'Processing'; // Trạng thái mặc định

            // Ghép thông tin người nhận vào recipient_address
            $full_recipient_address	 = "Người nhận: $recipient_name | SĐT: $recipient_phone | Địa chỉ: $recipient_address";

            $sql_order = "INSERT INTO orders (user_id, order_date, total_amount, status, recipient_address, recipient_phone) 
                          VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_order = $conn->prepare($sql_order);
            $stmt_order->execute([
                $user_id,
                $order_date,
                $total_amount,
                $status,
                $full_recipient_address,
                $recipient_phone
            ]);

            // ✅ 3. LẤY order_id VỪA TẠO
            $order_id = $conn->lastInsertId();

            // ✅ 4. LƯU CHI TIẾT SẢN PHẨM VÀO BẢNG order_details
            $sql_details = "INSERT INTO order_details (order_id, product_id, quantity, price_at_order) VALUES (?, ?, ?, ?)";
            $stmt_details = $conn->prepare($sql_details);

            foreach ($order_details_data as $detail) {
                $stmt_details->execute([
                    $order_id,
                    $detail['product_id'],
                    $detail['quantity'],
                    $detail['price_at_order']
                ]);
            }

            // ✅ 5. XÓA GIỎ HÀNG KHỎI SESSION
            unset($_SESSION['cart']);

            // ✅ 6. CHUYỂN HƯỚNG ĐẾN TRANG THÀNH CÔNG
            $_SESSION['message'] = '<div class="alert success">✅ Đặt hàng thành công! Mã đơn hàng: #' . $order_id . '</div>';
            header('Location: thongtindonhang.php?order_id=' . $order_id);
            exit();

        } catch (PDOException $e) {
            $message = '<div class="alert error">❌ Lỗi khi lưu đơn hàng: ' . $e->getMessage() . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán đơn hàng - Lâm Store</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/thanhtoan.css">
    
        
</head>

<body>
    <header>
        <div class="logo">Lâm Store</div>
        <div class="search-bar"><input type="text" placeholder="Tìm sản phẩm..."></div>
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
    <div class="checkout-container">
        <h2>🧾 Thông tin đặt hàng</h2>
        <hr>

        <?php echo $message; ?>

        <form class="checkout-form" method="POST">

            <div class="form-section">
                <h3>1. Thông tin người nhận</h3>
                <label for="recipient_name">Tên đầy đủ người nhận <span style="color:red;">*</span></label>
                <input type="text" id="recipient_name" name="recipient_name"
                    value="<?php echo htmlspecialchars($default_name); ?>" required>

                <label for="recipient_phone">Số điện thoại <span style="color:red;">*</span></label>
                <input type="text" id="recipient_phone" name="recipient_phone" required>

                <label for="recipient_address">Địa chỉ nhận hàng <span style="color:red;">*</span></label>
                <textarea id="recipient_address" name="recipient_address" rows="3" required placeholder="Số nhà, đường/phố, phường/xã, quận/huyện, tỉnh/thành phố"></textarea>
            </div>

            <div class="form-section">
                <h3>2. Phương thức thanh toán</h3>
                <label for="payment_method">Chọn phương thức</label>
                <select id="payment_method" name="payment_method">
                    <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                    <option value="BANK_TRANSFER">Chuyển khoản ngân hàng</option>
                </select>
                <p style="font-size: 0.9em; color: #666;">Bạn sẽ xác nhận lại tổng tiền ở bước tiếp theo.</p>
            </div>

            <div style="overflow: auto;">
                <a href="giohang.php" style="float: left; padding: 10px; color: #007bff; text-decoration: none;">&larr; Quay lại Giỏ hàng</a>
                <button type="submit" name="place_order" class="btn-place-order">Hoàn tất đặt hàng</button>
            </div>

        </form>

    </div>
</body>

</html>