<?php include("config.php"); 
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    
  <div class="navbar">
  <div class="brand">POS System</div>
  <div class="user">
    Hello, <?= $_SESSION['user']; ?> (<?= $_SESSION['role']; ?>) | 
    <a href="logout.php">Logout</a>
  </div>
</div>


<div class="wrapper">
  <div class="sidebar">
    <a href="dashboard.php" class="active">🏠 Dashboard</a>
    <a href="modules/products.php">📦 Products</a>
    <a href="modules/pos.php">🛒 POS</a>
    <a href="modules/sales.php">🧾 Sales</a>

    <?php if($_SESSION['role']=='admin'){ ?>
      <a href="modules/users.php">👥 Manage Users</a>
    <?php } ?>
  </div>

    <main class="content">
      <h2 class="page-title">Welcome to POS Dashboard</h2>
      <p>Select a module from the sidebar.</p>
      <div class="dashboard-stats">
  <div class="card">
    <h3>📦 Products</h3>
    <?php
    $res = $conn->query("SELECT COUNT(*) as c FROM products");
    $row = $res ? $res->fetch_assoc() : ['c'=>0];
    ?>
    <p><?= $row['c']; ?></p>
  </div>

  <div class="card">
  <h3>🛒 Sales Today</h3>
  <?php
  $res = $conn->query("SELECT COUNT(*) as c FROM sales WHERE DATE(created_at)=CURDATE()");
  $row = $res ? $res->fetch_assoc() : ['c'=>0];
  ?>
  <p><?= $row['c']; ?></p>
</div>
<div class="card">
  <h3>📊 Total Revenue</h3>
  <?php
$res = $conn->query("SELECT IFNULL(SUM(total),0) as t FROM sales");
$row = $res ? $res->fetch_assoc() : ['t'=>0];
?>
  <p>₱<?= $row['t']; ?></p>
</div>
<div class="card">
  <h3>💰 Revenue Today</h3>
  <?php
  $res = $conn->query("SELECT IFNULL(SUM(total),0) as t FROM sales WHERE DATE(created_at)=CURDATE()");
  $row = $res ? $res->fetch_assoc() : ['t'=>0];
  ?>
  <p>₱<?= $row['t']; ?></p>
</div>

  <div class="card">
    <h3>👤 User Role</h3>
    <p><?= $_SESSION['role']; ?></p>
  </div>
</div>



    </main>
  </div>
</body>
</html>
