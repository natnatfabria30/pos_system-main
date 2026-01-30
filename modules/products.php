<?php
include("../config.php");
if(!isset($_SESSION['user'])) { header("Location: ../login.php"); exit; }

// Handle Add Product
if (isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = floatval($_POST['price']);
    $conn->query("INSERT INTO products (name, price) VALUES ('$name', '$price')");
    header("Location: products.php"); exit;
}

// Fetch products
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Products</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    /* Modal Styles */
    .modal { display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6); }
    .modal-content { background:#fff; margin:10% auto; padding:20px; width:400px; border-radius:6px; position:relative; }
    .close { position:absolute; right:15px; top:10px; font-size:22px; cursor:pointer; }
  </style>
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


    <a href="pos.php">🛒 POS</a>
    <a href="sales.php">🧾 Sales</a>
     <?php if($_SESSION['role']=='admin'){ ?>
      <a href="users.php">👥 Manage Users</a>
    <?php } ?>
  </div>


    <main class="content">
    <h2 class="page-title">Products</h2>

    <?php if($_SESSION['role']=="admin"){ ?>
      <button type="button" class="btn" id="openBtn">➕ Add Product</button>
    <?php } ?>

    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Action</th></tr></thead>
        <tbody>
          <?php while($row=$result->fetch_assoc()){ ?>
            <tr>
              <td><?= $row['id']; ?></td>
              <td><?= $row['name']; ?></td>
              <td>₱<?= number_format($row['price'],2); ?></td>
              <td>
                <?php if($_SESSION['role']=="admin"){ ?>
                  <a href="edit_product.php?id=<?= $row['id']; ?>" class="btn btn-sm">✏ Edit</a>
                  <a href="delete_product.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete product?')">🗑 Delete</a>
                <?php } else { echo "👁 View"; } ?>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Modal for Add Product -->
<div id="productModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeBtn">&times;</span>
    <h3>Add Product</h3>
    <form method="POST">
      <label>Name:</label>
      <input type="text" name="name" required>
      
      <label>Price:</label>
      <input type="number" step="0.01" name="price" required>
      
      <button type="submit" name="add_product" class="btn">Save</button>
    </form>
  </div>
</div>

<script>
  // JS to control modal
  const modal = document.getElementById("productModal");
  const openBtn = document.getElementById("openBtn");
  const closeBtn = document.getElementById("closeBtn");

  if(openBtn){
    openBtn.onclick = () => { modal.style.display = "block"; }
  }
  closeBtn.onclick = () => { modal.style.display = "none"; }
  window.onclick = (e) => { if(e.target == modal){ modal.style.display = "none"; } }
</script>

</body>
</html>
