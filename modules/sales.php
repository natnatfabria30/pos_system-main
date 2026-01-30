<?php
include("../config.php");
if(!isset($_SESSION['user'])) { header("Location: ../login.php"); exit; }

// Fetch all sales with their items
$sales = $conn->query("
    SELECT s.*, si.product_id, si.quantity, si.price, p.name AS product_name
    FROM sales s
    LEFT JOIN sale_items si ON s.id = si.sale_id
    LEFT JOIN products p ON si.product_id = p.id
    ORDER BY s.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sales</title>
  <link rel="stylesheet" href="../assets/style.css">
  <style>
    .sale-block { border:1px solid #ccc; margin-bottom:15px; border-radius:8px; background:#fff; }
    .sale-header { background:#f4f4f4; padding:10px; font-weight:bold; display:flex; justify-content:space-between; }
    .sale-items { list-style:none; padding:10px; margin:0; }
    .sale-items li { display:flex; justify-content:space-between; padding:5px 0; border-bottom:1px dashed #ddd; }
    .sale-items li:last-child { border-bottom:none; }
    .badge { background:#007bff; color:#fff; padding:2px 6px; border-radius:4px; font-size:12px; }
    .summary { padding:10px; font-size:14px; background:#fafafa; border-top:1px solid #eee; }
    .summary span { display:inline-block; margin-right:15px; }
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
    <h2 class="page-title">Sales Records</h2>

    <?php
    $currentSale = null;
    $items = [];
    while ($row = $sales->fetch_assoc()) {
        if ($currentSale !== $row['id']) {
            // Print previous sale block
            if ($currentSale !== null) {
                echo "<ul class='sale-items'>";
                foreach ($items as $it) {
                    echo "<li><span>{$it['product_name']}</span> <span class='badge'>x{$it['qty']}</span> <span>₱" . number_format($it['price'],2) . "</span></li>";
                }
                echo "</ul>";

                // Sale summary with cash + change
                echo "<div class='summary'>
                        <span>💰 Cash: ₱" . number_format($prevRow['cash'],2) . "</span>
                        <span>🧾 Change: ₱" . number_format($prevRow['change_due'],2) . "</span>
                      </div>";
                echo "</div>";
            }

            // Start new sale block
            $currentSale = $row['id'];
            $items = [];
            $prevRow = $row; // keep reference for summary
            echo "<div class='sale-block'>";
            echo "<div class='sale-header'>
                    <span>🧾 Sale #{$row['id']} | User: {$row['user']}</span>
                    <span>Total: ₱" . number_format($row['total'],2) . " | ".date("M d, Y H:i", strtotime($row['created_at']))."</span>
                  </div>";
        }

        // Collect items
        if ($row['product_name']) {
            $items[] = [
                'product_name' => $row['product_name'],
                'qty' => $row['quantity'],
                'price' => $row['price']
            ];
        }
    }

    // Print last sale
    if ($currentSale !== null) {
        echo "<ul class='sale-items'>";
        foreach ($items as $it) {
            echo "<li><span>{$it['product_name']}</span> <span class='badge'>x{$it['qty']}</span> <span>₱" . number_format($it['price'],2) . "</span></li>";
        }
        echo "</ul>";

        echo "<div class='summary'>
                <span>💰 Cash: ₱" . number_format($prevRow['cash'],2) . "</span>
                <span>🧾 Change: ₱" . number_format($prevRow['change_due'],2) . "</span>
              </div>";
        echo "</div>";
    }
    ?>
  </main>
</div>
</body>
</html>
