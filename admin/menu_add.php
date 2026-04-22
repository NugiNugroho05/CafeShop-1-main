<?php
include '../config/db.php';
session_start();
if ($_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit; }

if (isset($_POST['save'])) {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $desc = $_POST['description'];
  mysqli_query($conn, "INSERT INTO menu (name,price,description) VALUES ('$name','$price','$desc')");
  header("Location: menu.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Menu</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <main class="main-content">
    <h1>Tambah Menu</h1>
    <form method="POST">
      <input type="text" name="name" placeholder="Nama Menu" required>
      <input type="number" name="price" placeholder="Harga" required>
      <textarea name="description" placeholder="Deskripsi"></textarea>
      <button type="submit" name="save">Simpan</button>
    </form>
  </main>
</body>
</html>
