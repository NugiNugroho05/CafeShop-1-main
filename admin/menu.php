<?php
include '../config/db.php';
session_start();
if ($_SESSION['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}
$menus = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Menu - Admin CafeShop</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <aside class="sidebar">
    <h2>Admin CafeShop</h2>
    <ul>
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="menu.php" class="active">Kelola Menu</a></li>
      <li><a href="orders.php">Pesanan</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </aside>
  <main class="main-content">
    <h1>Kelola Menu</h1>
    <a href="menu_add.php" class="btn">+ Tambah Menu</a>
    <table>
      <tr><th>No</th><th>Nama</th><th>Harga</th><th>Deskripsi</th><th>Aksi</th></tr>
      <?php $no=1; while($row=mysqli_fetch_assoc($menus)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['name'] ?></td>
        <td>Rp <?= number_format($row['price'],0,',','.') ?></td>
        <td><?= $row['description'] ?></td>
        <td>
          <a href="menu_edit.php?id=<?= $row['id'] ?>">Edit</a> | 
          <a href="menu_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </main>
</body>
</html>