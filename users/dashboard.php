<?php
session_start();
if ($_SESSION['role'] != 'user') {
  header("Location: ../login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Home | CafeShop</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <nav class="navbar">
    <h1>CafeShop</h1>
    <a href="cart.php">Keranjang</a>
    <a href="../logout.php">Logout</a>
  </nav>
  <section class="menu-list">
    <h2>Menu Hari Ini</h2>
    <div class="menu-grid">
      <div class="menu-item">
        <img src="../assets/images/coffee-bg.jpg" alt="">
        <h3>Espresso</h3>
        <p>Rp 25.000</p>
        <button>Tambah ke Keranjang</button>
      </div>
    </div>
  </section>
</body>
</html>
