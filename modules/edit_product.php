<?php
include("../config.php");
if(!isset($_SESSION['user'])) { header("Location: ../login.php"); exit; }

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories");

if(isset($_POST['update'])){
  $name = $_POST['name'];
  $cat  = $_POST['category'];
  $price= $_POST['price'];

  $conn->query("UPDATE products SET name='$name', price='$price' WHERE id=$id");
  header("Location: products.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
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
    <h2>Edit Product</h2>
    <form method="POST">
      <label>Name</label>
      <input type="text" name="name" value="<?= $product['name']; ?>" required>


      <label>Price</label>
      <input type="number" step="0.01" name="price" value="<?= $product['price']; ?>" required>

      <button type="submit" name="update" class="btn">💾 Update</button>
    </form>
  </main>
</div>
</body>
</html>
