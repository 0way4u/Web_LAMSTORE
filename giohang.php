<?php


session_start();
require_once 'db.php';

// ****************************************************
// 💡 SCRIPT KIỂM TRA ĐĂNG NHẬP VÀ CHUYỂN HƯỚNG
// ****************************************************
if (!isset($_SESSION['user'])) {
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}
// ****************************************************

// Khởi tạo giỏ hàng nếu chưa tồn tại
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// === LOGIC XỬ LÝ GIỎ HÀNG ===

// 1. XỬ LÝ XÓA SẢN PHẨM
if (isset($_GET['delete'])) {
    $product_id_to_delete = (int)$_GET['delete'];
    if (isset($_SESSION['cart'][$product_id_to_delete])) {
        unset($_SESSION['cart'][$product_id_to_delete]);
    }
    header('Location: giohang.php');
    exit();
}

// 2. XỬ LÝ THÊM SẢN PHẨM (từ trang khác)
if (isset($_GET['add'])) {
    $product_id_to_add = (int)$_GET['add'];

    if (isset($_SESSION['cart'][$product_id_to_add])) {
        $_SESSION['cart'][$product_id_to_add]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$product_id_to_add] = [
            'product_id' => $product_id_to_add,
            'quantity' => 1
        ];
    }

    header('Location: giohang.php');
    exit();
}

// 3. XỬ LÝ CẬP NHẬT SỐ LƯỢNG (KHI SUBMIT FORM)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        $product_id = (int)$product_id;
        $quantity = (int)$quantity;

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } elseif (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        }
    }
    header('Location: giohang.php');
    exit();
}

// 4. TRUY VẤN DỮ LIỆU CỦA CÁC SẢN PHẨM TRONG GIỎ HÀNG
$cart_items = $_SESSION['cart'];
$products_in_cart = [];
$total_cart_price = 0;

if (!empty($cart_items)) {
    $product_ids = array_keys($cart_items);
    $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';

    try {
        global $conn;

        $sql = "SELECT product_id, product_name, price, image_url, stock_quantity FROM products WHERE product_id IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        $stmt->execute($product_ids);
        $products_db = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($products_db as $product) {
            $product_id = $product['product_id'];
            $quantity = $cart_items[$product_id]['quantity'];
            $subtotal = $product['price'] * $quantity;
            $total_cart_price += $subtotal;

            $products_in_cart[] = [
                'product_id' => $product_id,
                'name' => $product['product_name'],
                'price' => $product['price'],
                'image_url' => $product['image_url'],
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'stock' => $product['stock_quantity']
            ];
        }
    } catch (PDOException $e) {
        die("Lỗi CSDL khi tải giỏ hàng: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng của bạn - Lâm Store</title>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/giohang.css">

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
                <span>Xin chào, <b><?php echo $_SESSION['user']['username']; ?></b></span>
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
        <img src="../img_LamStore/house.png" alt="">
        <a href="index.php">Trang chủ</a>
        <img src="../img_LamStore/mobile.png" alt="">
        <a href="dienthoai.php">Điện thoại</a>
        <img src="../img_LamStore/airpod.png" alt="">
        <a href="airpod.php">Airpod</a>
        <img src="../img_LamStore/laptop.png" alt="">
        <a href="laptop.php">Laptop</a>
        <img src="../img_LamStore/pencil.png" alt="">
        <a href="phukien.php">Phụ kiện</a>
        <img src="../img_LamStore/watch.png" alt="">
        <a href="dongho.php">Đồng hồ</a>
    </nav>

    <div class="cart-container">
        <h2>🛒 Giỏ hàng của bạn</h2>
        <hr>

        <?php if (empty($products_in_cart)): ?>
            <p style="text-align: center; padding: 30px;">Giỏ hàng của bạn hiện đang trống. Hãy quay lại <a href="index.php">Trang chủ</a> để mua sắm!</p>
        <?php else: ?>

            <form action="giohang.php" method="POST">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products_in_cart as $item): ?>
                            <tr>
                                <td style="display: flex; align-items: center;">
                                    <img src="<?php echo $item['image_url']; ?>" alt="<?php echo $item['name']; ?>" class="cart-item-img">
                                    <div class="item-name" style="margin-left: 10px;">
                                        <a href="chi_tiet_san_pham.php?id=<?php echo $item['product_id']; ?>">
                                            <?php echo $item['name']; ?>
                                        </a>
                                    </div>
                                </td>
                                <td><?php echo number_format($item['price']); ?>đ</td>
                                <td class="item-quantity">
                                    <input type="number"
                                        name="quantity[<?php echo $item['product_id']; ?>]"
                                        value="<?php echo $item['quantity']; ?>"
                                        min="1"
                                        max="<?php echo $item['stock']; ?>"
                                        required>
                                </td>
                                <td><?php echo number_format($item['subtotal']); ?>đ</td>
                                <td class="item-action">
                                    <a href="giohang.php?delete=<?php echo $item['product_id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                                        Xóa
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="cart-summary">
                    Tổng cộng: <span style="color: #d9534f; font-size: 1.5em;"><?php echo number_format($total_cart_price); ?>đ</span>
                </div>

                <div class="cart-actions">
                    <a href="index.php" class="btn">Tiếp tục mua sắm</a>
                    <button type="submit" name="update_cart" class="btn btn-update">Cập nhật Giỏ hàng</button>
                    <a href="thanhtoan.php" class="btn btn-checkout">Thanh toán</a>
                </div>
            </form>

        <?php endif; ?>

        <div class="order-button">
            <a href="thongtindonhang.php" class="btn">Đơn hàng của tôi</a> <!-- Nút đơn hàng của tôi -->
        </div>
    </div>
</body>

</html>