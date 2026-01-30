<?php
include("../config.php");
if(!isset($_SESSION['user'])) { header("Location: ../login.php"); exit; }

// Fetch all products
$products = $conn->query("SELECT * FROM products ORDER BY name ASC");

// Handle checkout
$success = "";
if (isset($_POST['checkout'])) {
    $items = $_POST['items']; // JSON from hidden field
    $itemsArr = json_decode($items, true);
    $total = floatval($_POST['total']);
    $cash = floatval($_POST['cash']);
    $change = floatval($_POST['change']);
    
    if ($total > 0 && $cash >= $total) {
        // Insert into sales (with cash + change)
        $stmt = $conn->prepare("INSERT INTO sales(user, total, cash, change_due, created_at) VALUES(?,?,?,?,NOW())");
        $stmt->bind_param("sddd", $_SESSION['user'], $total, $cash, $change);
        $stmt->execute();
        $sale_id = $stmt->insert_id;
        $stmt->close();

        // Insert sale items
        $stmt2 = $conn->prepare("INSERT INTO sale_items(sale_id, product_id, quantity, price, subtotal)
                                 VALUES(?,?,?,?,?)");
        foreach ($itemsArr as $item) {
            $pid = intval($item['id']);
            $qty = intval($item['qty']);
            $price = floatval($item['price']);
            $subtotal = $qty * $price;
            $stmt2->bind_param("iiidd", $sale_id, $pid, $qty, $price, $subtotal);
            $stmt2->execute();
        }
        $stmt2->close();

        $success = "✅ Sale completed successfully! Change: ₱" . number_format($change,2);
    } else {
        $success = "❌ Cash must be greater than or equal to Total!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>POS</title>
  <link rel="stylesheet" href="../assets/style.css">
  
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
    <a href="../dashboard.php">🏠 Dashboard</a>
    <a href="products.php">📦 Products</a>


    <a href="pos.php">🛒 POS</a>
    <a href="sales.php">🧾 Sales</a>
     <?php if($_SESSION['role']=='admin'){ ?>
      <a href="users.php">👥 Manage Users</a>
    <?php } ?>
  </div>

    <main class="content">
    <h2 class="page-title">Point of Sale</h2>

    <?php if($success){ 
        if(strpos($success,"❌")!==false){
            echo "<div class='error'>$success</div>"; 
        } else {
            echo "<div class='success'>$success</div>"; 
        }
    } ?>

    <div class="pos-container">
      <!-- Product Grid -->
      <div class="product-list">
        <?php while($p = $products->fetch_assoc()){ ?>
          <div class="product" data-id="<?= $p['id']; ?>" data-name="<?= htmlspecialchars($p['name']); ?>" data-price="<?= $p['price']; ?>">
            <strong><?= $p['name']; ?></strong><br>
            ₱<?= number_format($p['price'],2); ?>
          </div>
        <?php } ?>
      </div>

      <!-- Cart -->
      <div class="cart">
        <h3>🛒 Cart</h3>
        <div id="cartItems"></div>
        <div class="total">Total: ₱<span id="total">0.00</span></div>

        <form method="POST" onsubmit="return prepareCheckout();">
          <input type="hidden" name="items" id="itemsField">
          <input type="hidden" name="total" id="totalField">
          <input type="hidden" name="cash" id="cashField">
          <input type="hidden" name="change" id="changeField">

          <div class="payment-box">
            <label>💵 Cash Given:</label>
            <input type="number" id="cashGiven" placeholder="Enter cash amount" oninput="calcChange()" required min="0" step="0.01">

            <label>🧾 Change:</label>
            <div id="changeDisplay">₱0.00</div>
          </div>

          <button type="submit" name="checkout" class="checkout-btn">✅ Checkout</button>
        </form>
      </div>
    </div>
  </main>
</div>

<script>
  let cart = [];

  function renderCart(){
    const cartDiv = document.getElementById("cartItems");
    const totalSpan = document.getElementById("total");
    cartDiv.innerHTML = "";
    let total = 0;

    cart.forEach((item,i)=>{
      let subtotal = item.qty * item.price;
      total += subtotal;
      cartDiv.innerHTML += `
        <div class="cart-item">
          <span>${item.name}</span>
          <span>₱${item.price.toFixed(2)}</span>
          <input type="number" min="1" value="${item.qty}" onchange="updateQty(${i},this.value)">
          <span>₱${subtotal.toFixed(2)}</span>
          <button type="button" onclick="removeItem(${i})">🗑</button>
        </div>
      `;
    });

    totalSpan.innerText = total.toFixed(2);
    calcChange();
  }

  function addToCart(id,name,price){
    let existing = cart.find(p=>p.id==id);
    if(existing){
      existing.qty++;
    } else {
      cart.push({id:id,name:name,price:parseFloat(price),qty:1});
    }
    renderCart();
  }

  function updateQty(index,value){
    let qty = parseInt(value);
    if(isNaN(qty) || qty<=0){ qty=1; }
    cart[index].qty = qty;
    renderCart();
  }

  function removeItem(index){
    cart.splice(index,1);
    renderCart();
  }

  function calcChange(){
    let total = parseFloat(document.getElementById("total").innerText) || 0;
    let cash = parseFloat(document.getElementById("cashGiven").value) || 0;
    let change = cash - total;
    if(change < 0) change = 0;
    document.getElementById("changeDisplay").innerText = "₱" + change.toFixed(2);
    document.getElementById("cashField").value = cash;
    document.getElementById("changeField").value = change;
  }

  function prepareCheckout(){
    let total = parseFloat(document.getElementById("total").innerText);
    let cash = parseFloat(document.getElementById("cashGiven").value);
    if(cash < total){
      alert("❌ Cash must be greater than or equal to Total.");
      return false;
    }
    document.getElementById("itemsField").value = JSON.stringify(cart);
    document.getElementById("totalField").value = total;
    return cart.length>0;
  }

  // Product click
  document.querySelectorAll(".product").forEach(p=>{
    p.addEventListener("click",()=>{
      addToCart(p.dataset.id,p.dataset.name,p.dataset.price);
    });
  });
</script>

</body>
</html>
