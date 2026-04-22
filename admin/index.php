<?php
session_start();
if ($_SESSION['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | CafeShop</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <aside class="sidebar">
    <h2>CafeShop Admin</h2>
    <ul>
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="menu.php">Kelola Menu</a></li>
      <li><a href="orders.php">Pesanan</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="main-content">
    <h1>Selamat Datang, Admin ☕</h1>
    <div class="stats">
      <div class="card">Total Menu: 15</div>
      <div class="card">Pesanan Hari Ini: 42</div>
      <div class="card">Pendapatan: Rp 3.240.000</div>
    </div>
  </main>
</body>
</html>
