<?php
include("../config.php");
if(!isset($_SESSION['user'])) { header("Location: ../login.php"); exit; }

$categories = $conn->query("SELECT * FROM categories");

if(isset($_POST['save'])){
  $name = $_POST['name'];
  $cat  = $_POST['category'];
  $price= $_POST['price'];

  $conn->query("INSERT INTO products (name, category_id, price) VALUES ('$name','$cat','$price')");
  header("Location: products.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="navbar">
    <div class="brand">POS System</div>
<div class="user">
    Hello, <?= $_SESSION['user']; ?> (<?= $_SESSION['role']; ?>) | 
    <a href="logout.php">Logout</a>
  </div></div>

<div class="wrapper">
  <div class="sidebar">
    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="products.php">📦 Products</a>

    <?php if($_SESSION['role']=='admin'){ ?>
      <a href="users.php">👥 Manage Users</a>
    <?php } ?>

    <a href="pos.php">🛒 POS</a>
    <a href="sales.php">🧾 Sales</a>
  </div>

  <main class="content">
    <h2>Add Product</h2>
    <form method="POST">
      <label>Name</label>
      <input type="text" name="name" required>

      <label>Price</label>
      <input type="number" step="0.01" name="price" required>

      <button type="submit" name="save" class="btn">💾 Save</button>
    </form>
  </main>
</div>
</body>
</html>
