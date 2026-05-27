<?php

session_start();

// 1. KẾT NỐI CSDL
require_once 'db.php';

$products = [];

try {
  // 2. TRUY VẤN CHỈ SẢN PHẨM ĐIỆN THOẠI
  $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = 1 ORDER BY product_id DESC");
  $stmt->execute();
  $products = $stmt->fetchAll();
} catch (PDOException $e) {
  die("Lỗi CSDL: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Điện thoại - Lâm Store</title>
  <link rel="stylesheet" href="css/main.css">
</head>

<body>

  <header>
    <div class="logo">Lâm Store</div>
    <div class="search-bar">
      <input type="text" placeholder="Tìm sản phẩm...">
    </div>
    <div class="nav-right">
      <?php if (isset($_SESSION['user'])): ?>
        <img src="img_LamStore/user.png" alt="login" title="login">
        <span>Xin chào, <b><?php echo $_SESSION['user']['username']; ?></b></span>
        <a href="logout.php" style="margin-left:10px; color:red;">Đăng xuất</a>
      <?php else: ?>
        <img src="img_LamStore/user.png" alt="login" title="login">
        <a href="login.php">Đăng nhập</a>
      <?php endif; ?>

      <img src="img_LamStore/cart.png" alt="store" title="giỏ hàng" style="margin-left: 15px;">
      <a href="giohang.php">Giỏ hàng</a>
      
    </div>
  </header>

  <nav>
    <img src="img_LamStore/house.png" alt="">
    <a href="index.php">Trang chủ</a>
    <img src="img_LamStore/mobile.png" alt="">
    <a href="dienthoai.php">Điện thoại</a>
    <img src="img_LamStore/airpod.png" alt="">
    <a href="airpod.php">Airpod</a>
    <img src="img_LamStore/laptop.png" alt="">
    <a href="laptop.php">Laptop</a>
    <img src="img_LamStore/pencil.png" alt="">
    <a href="phukien.php">Phụ kiện</a>
    <img src="img_LamStore/watch.png" alt="">
    <a href="dongho.php">Đồng hồ</a>
  </nav>

  <div class="banner">
    <h1>🔥 Điện thoại chính hãng - Giá tốt nhất</h1>
    <p>Lâm Store bảo đảm chất lượng tốt nhất</p>
  </div>

  <div class="slideshow">
    <img src="../img_LamStore/abc.png" class="slide active">
    <img src="../img_LamStore/e.jpg" class="slide">
    <img src="../img_LamStore/d.png" class="slide">
    <img src="../img_LamStore/mac.png" class="slide">
    <img src="../img_LamStore/mac2.jpg" class="slide">
    <img src="../img_LamStore/j.webp" class="slide">
    <img src="../img_LamStore/h.jpg" class="slide">
  </div>

  <script src="script.js"></script>

  <div class="products">
    <?php
    foreach ($products as $product) :
    ?>
      <div class="product">
        <a href="chi_tiet_san_pham.php?id=<?php echo $product['product_id']; ?>">
          <img src="<?php echo $product['image_url']; ?>" alt="<?php echo $product['product_name']; ?>">
        </a>
        <h3><?php echo $product['product_name']; ?></h3>
        <p><?php echo number_format($product['price']); ?>đ</p>
        <button onclick="themVaoGioHang(<?php echo $product['product_id']; ?>)">Thêm vào giỏ hàng</button>
        <button onclick="mua(<?php echo $product['product_id']; ?>)">mua</button>
      </div>
    <?php endforeach;

    if (empty($products)) {
      echo '<div style="text-align: center; width: 100%; padding: 20px;">❌ Không tìm thấy sản phẩm nào.</div>';
    }
    ?>
  </div>

  <script>
    function themVaoGioHang(productId) {
      window.location.href = 'giohang.php?add=' + productId;
    }
    function mua(productId) {
      window.location.href = 'giohang.php?add=' + productId;
    }
  </script>

</body>

</html>