<?php
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang chủ - Lâm Store</title>
  <link rel="stylesheet" href="css/main.css">
</head>
<body>

  <!-- Header cố định -->
  <header>
    <div class="logo">Lâm Store</div>

    <div class="search-bar">
      <input type="text" placeholder="Tìm sản phẩm...">
    </div>

    <div class="nav-right">
      <img src="img_LamStore/user.png" alt="login" title="login">

      <?php if(isset($_SESSION['user'])): ?>
          <!-- Nếu đã đăng nhập -->
          <span>Xin chào, <b><?php echo $_SESSION['user']['username']; ?></b></span>
          <a href="logout.php" style="margin-left:10px; color:red;">Đăng xuất</a>
      <?php else: ?>
          <!-- Nếu chưa đăng nhập -->
          <a href="login.php">Đăng nhập</a>
      <?php endif; ?>

      <img src="img_LamStore/cart.png" alt="store" title="giỏ hàng">
      <a href="giohang.php">Giỏ hàng</a>
    </div>
  </header>

  <!-- Thanh menu -->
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

  <!-- Banner -->
  <div class="banner">
    <h1>Chào mừng đến Lâm Store!</h1>
    <p>Lâm Store bảo đảm chất lượng như cái cc</p>
  </div>

  <!-- Slideshow -->
  <div class="slideshow">
    <img src="img_LamStore/abc.png" class="slide active">
    <img src="img_LamStore/e.jpg" class="slide">
    <img src="img_LamStore/d.png" class="slide">
    <img src="img_LamStore/mac.png" class="slide">
    <img src="img_LamStore/mac2.jpg" class="slide">
    <img src="img_LamStore/j.webp" class="slide">
    <img src="img_LamStore/h.jpg" class="slide">
  </div>

  <script src="script.js"></script>

  <!-- Sản phẩm -->
  <div class="products">
    <div class="product">
      <img src="img_LamStore/abc.png" alt="iPhone 17">
      <h3>iPhone 17</h3>
      <p>24.690.000đ</p>
    </div>

    <div class="product">
      <img src="img_LamStore/abc.png" alt="iPhone 17 pro">
      <h3>iPhone 17 pro</h3>
      <p>26.990.000đ</p>
    </div>

    <div class="product">
      <img src="img_LamStore/abc.png" alt="iPhone 17 promax">
      <h3>iPhone 17 promax</h3>
      <p>22.990.000đ</p>
    </div>
  </div>

</body>
</html>2
