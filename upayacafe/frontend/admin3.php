<?php
session_start();

// Handle checkout form submission
$checkoutMessage = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $paymentType = $_POST['paymentType'] ?? 'cash';
    $order = $_SESSION['order'] ?? [];

    $total = 0.0;
    foreach ($order as $item) {
        $total += $item['price'] * $item['qty'];
    }

    // Load existing orders
    $existingOrders = [];
    if (file_exists('orders.json')) {
        $existingOrders = json_decode(file_get_contents('orders.json'), true);
        if (!is_array($existingOrders)) {
            $existingOrders = [];
        }
    }

    // Add new order to list
    $existingOrders[] = [
        'order' => $order,
        'total' => $total,
        'payment' => $paymentType,
        'timestamp' => date('Y-m-d H:i:s')
    ];

    // Save back to file
    file_put_contents('orders.json', json_encode($existingOrders, JSON_PRETTY_PRINT));

    // Clear session
    // unset($_SESSION['order']);

    // Redirect to orders page
    header("Location: receipt.php");
    exit();
}
// Handle AJAX addItem requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addItem'])) {
    $name = $_POST['name'];
    $price = (float)$_POST['price'];
    $qty = 1;

    if (!isset($_SESSION['order'])) {
        $_SESSION['order'] = [];
    }

    $found = false;
    foreach ($_SESSION['order'] as &$item) {
        if ($item['name'] === $name) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['order'][] = ['name' => $name, 'price' => $price, 'qty' => $qty];
    }

    header('Content-Type: application/json');
    echo json_encode($_SESSION['order']);
    exit();
}

// Handle Clear order button AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clearOrder'])) {
    unset($_SESSION['order']);
    header('Content-Type: application/json');
    echo json_encode([]);
    exit();
}

// Prepare order summary HTML for page load (without total)
$order = $_SESSION['order'] ?? [];
$orderItemsHtml = '';
if (!empty($order)) {
    foreach ($order as $item) {
        $subtotal = $item['price'] * $item['qty'];
        $orderItemsHtml .= "<div class='order-item'>".htmlspecialchars($item['name'])." - ₱{$subtotal}  x {$item['qty']}</div>";
    }
} else {
    $orderItemsHtml = "<p>No items added yet.</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Upâyâ Café | POS System</title>
  <link rel="stylesheet" href="menu.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600&family=Poppins:wght@400;500&display=swap" rel="stylesheet" />
</head>
<body>


  <div class="logo">
    <h1>Upâyâ</h1>
    <p>Café</p>
    
  </div>

    <div class="pos-container">
    <!-- Sidebar -->
    <div class="sidebar">
  <!-- Home Button -->
    <a href="admin.php" class="icon active">🏠</a>
    <a href="orderhistory.php" class="icon active">📝</a>
    <a href="inventory.php" class="icon active">📦</a>
    <a href="salesreport.php" class="icon active">📊</a>
    <a href="settings.php" class="icon active">⚙️</a>
    <a href="logout.php" class="icon active">⬅️</a>
    </div>
    <!-- Main Menu Section -->
    <div class="menu-section">
    <div class="search-bar">
      <input type="text" placeholder="SEARCH FOR PRODUCT" id="search-box" />
    </div>

    <div class="category-tabs">
        <button><a href="admin.php">COFFEE</a></button>
        <button><a href="admin1.php">PREMIUM MATCHA SERIES</a></button>
        <button><a href="admin2.php">NON-COFFEE DRINKS</a></button>
        <button><a href="admin3.php"><h3>FRAPPE</h3></a></button>
        <button><a href="admin4.php">FRUIT SODA</a></button>
        <button><a href="admin5.php">PREMIUM TEA SERIES</a></button>
        <button><a href="admin6.php">COOKIES & MUFFINS</a></button>
        <button><a href="admin7.php">WAFFLES</a></button>
        <button><a href="admin8.php">FLAVORED FRIES</a></button>
        <button><a href="admin9.php">PASTA</a></button>
        <button><a href="admin10.php">ADD-ONS</a></button>
    </div>

    <div class="product-grid" id="product-grid">
      <h3>FRAPPE (NON-COFFEE)</h3>
      <div class="items">
        <div class="item" data-name="Chocolate Lava" data-price="165">Chocolate Lava - 165</div>
        <div class="item" data-name="Strawberry" data-price="165">Strawberry - 165</div>
        <div class="item" data-name="Blueberry " data-price="165">Blueberry - 165</div>
        <div class="item" data-name="Blueberry & Strawberry" data-price="165">Blueberry & Strawberry - 165</div>
        <div class="item" data-name="Passion Fruit" data-price="165">Passion Fruit - 165</div>
        <div class="item" data-name="Peach" data-price="165">Peach - 165</div>
        <div class="item" data-name="Peach Mango" data-price="175">Peach Mango - 175</div>
        <div class="item" data-name=">Black Forest" data-price="165">>Black Forest - 165</div>
        <div class="item" data-name="Matcha" data-price="175">Matcha - 175</div>
        <div class="item" data-name="Strawberry Matcha" data-price="165">Strawberry Matcha - 165</div>
        <div class="item" data-name="Blueberry Matcha" data-price="185">Blueberry Matcha - 185</div>
        <div class="item" data-name="Chocolate Lava" data-price="165">Blueberry Latte - 165</div>
        <div class="item" data-name="White Choco Matcha" data-price="155">Blueberry Latte - 155</div>
        <div class="item" data-name="Oreo " data-price="175">Oreo  - 175</div>
      </div>

      <h3>FRAPPE (COFFEE)</h3>
      <div class="items">
        <div class="item" data-name="Caramel Popcorn" data-price="165">Caramel Popcorn - 165</div>
        <div class="item" data-name="Java Chip Frappe" data-price="165">Java Chip Frappe - 165</div>
        <div class="item" data-name="Biscoff Frappe" data-price="165">Biscoff Frappe - 165</div>
      </div>
    </div>
  </div>

    <!-- Order Summary -->
    <div class="order-summary">
      
      <h3>Order Summary</h3>
      <div class="summary-box" id="order-summary-box"><?= $orderItemsHtml ?></div>

       <div class="checkout-row">
      <button class="clear">Clear</button>
      <button class="void">Void</button>
      <a href="checkout.php" class="checkout" style="display:inline-block;text-decoration:none;">
  <button type="button" class="checkout">CHECKOUT ORDER</button>
</a>

    </div>  
  </div>

<script src="pos.js"></script>
<!-- VOID PASSWORD POPUP -->
<div id="voidModal" class="modal">
  <div class="modal-content">
      <h3>Admin Authorization Required</h3>
      <p>Enter admin password to continue:</p>

      <input type="password" id="voidPassword" placeholder="Enter password">

      <div class="modal-buttons">
          <button id="cancelVoid">Cancel</button>
          <button id="confirmVoid">Confirm</button>
      </div>
  </div>
</div>

</body>
</html>
