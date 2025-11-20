<?php
session_start();

// Handle checkout form submission remains here for compatibility if needed (optional)
// But checkout processing is recommended to be done in checkout.php to keep separation

// Load current order for display in POS
$order = $_SESSION['order'] ?? [];

// Handle AJAX addItem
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

// Handle clearOrder AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clearOrder'])) {
    unset($_SESSION['order']);
    header('Content-Type: application/json');
    echo json_encode([]);
    exit();
}

// Prepare order summary HTML
$order = $_SESSION['order'] ?? [];
$orderItemsHtml = '';
if (!empty($order)) {
    foreach ($order as $item) {
        $subtotal = $item['price'] * $item['qty'];
        $orderItemsHtml .= "<div class='order-item'>" . htmlspecialchars($item['name']) . " - ₱{$subtotal} x {$item['qty']}</div>";
    }
} else {
    $orderItemsHtml = "<p>No items added yet.</p>"; // Show this after checkout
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
        <a href="admin.php" class="icon active">🏠</a>
        <a href="orderhistory.php" class="icon active">📝</a>
        <a href="inventory.php" class="icon active">📦</a>
        <a href="salesreport.php" class="icon active">📊</a>
        <a href="settings.php" class="icon active">⚙️</a>
        <a href="logout.php" class="icon active">⬅️</a>
    </div>

    <!-- Main Menu -->
    <div class="menu-section">
      <div class="search-bar">
        <input type="text" placeholder="SEARCH FOR PRODUCT" id="search-box" />
      </div>

      <div class="category-tabs">
        <button class="tab-link active" data-page="admin.php"><h3>COFFEE</h3></button>
        <button class="tab-link" data-page="admin1.php">PREMIUM MATCHA SERIES</button>
        <button class="tab-link" data-page="admin2.php">NON-COFFEE DRINKS</button>
        <button class="tab-link" data-page="admin3.php">FRAPPE</button>
        <button class="tab-link" data-page="admin4.php">FRUIT SODA</button>
        <button class="tab-link" data-page="admin5.php">PREMIUM TEA SERIES</button>
        <button class="tab-link" data-page="admin6.php">COOKIES & MUFFINS</button>
        <button class="tab-link" data-page="admin7.php">WAFFLES</button>
        <button class="tab-link" data-page="admin8.php">FLAVORED FRIES</button>
        <button class="tab-link" data-page="admin9.php">PASTA</button>
        <button class="tab-link" data-page="admin10.php">ADD-ONS</button>
      </div>

      <div class="product-grid" id="product-grid">

        <h3>ESPRESSO</h3>
        <div class="items">
          <div class="item" data-name="Americano" data-price="110">Americano - 110</div>
          <div class="item" data-name="Cafe Latte" data-price="120">Cafe Latte - 120</div>
          <div class="item" data-name="Caramel Macchiato" data-price="135">Caramel Macchiato - 135</div>
          <div class="item" data-name="Iced Mocha" data-price="125">Iced Mocha - 125</div>
          <div class="item" data-name="White Chocolate Mocha" data-price="135">White Chocolate Mocha - 135</div>
          <div class="item" data-name="Salted Caramel Latte" data-price="135">Salted Caramel Latte - 135</div>
          <div class="item" data-name="Spanish Latte" data-price="130">Spanish Latte - 130</div>
          <div class="item" data-name="Hazelnut Latte" data-price="130">Hazelnut Latte - 130</div>
          <div class="item" data-name="French Vanilla Latte" data-price="110">French Vanilla Latte - 110</div>
          <div class="item" data-name="English Toffee Latte" data-price="120">English Toffee Latte - 120</div>
          <div class="item" data-name="Short Bread Cookie Latte" data-price="130">Short Bread Cookie Latte - 130</div>
        </div>

        <h3>MUST-TRY COFFEE FLAVORS</h3>
        <div class="items">
          <div class="item" data-name="Butterscotch Latte" data-price="135">Butterscotch Latte - 135</div>
          <div class="item" data-name="Roasted Almond Latte" data-price="130">Roasted Almond Latte - 130</div>
          <div class="item" data-name="Macadamia Nut Latte" data-price="130">Macadamia Nut Latte - 130</div>
          <div class="item" data-name="Toasted Marshmallow Latte" data-price="135">Toasted Marshmallow Latte - 135</div>
        </div>

        <h3>SPECIAL COFFEE FLAVORS</h3>
        <div class="items">
          <div class="item" data-name="Sea Salt Latte" data-price="140">Sea Salt Latte - 140</div>
          <div class="item" data-name="Pumpkin Spice Latte" data-price="140">Pumpkin Spice Latte - 140</div>
          <div class="item" data-name="Choco Mint Latte" data-price="145">Choco Mint Latte - 145</div>
          <div class="item" data-name="Biscoff Latte" data-price="145">Biscoff Latte - 145</div>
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
        <!-- LINK TO checkout.php - shows order details and allows checkout -->
        <a href="checkout.php" class="checkout" style="display:inline-block;text-decoration:none;"> 
          <button type="button" class="checkout">CHECKOUT ORDER</button>
        </a>
      </div> 
    </div>

</div> <!-- END pos-container -->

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

<script src="pos.js"></script>

<script>
document.querySelector('.clear').addEventListener('click', function(e) {
    e.preventDefault();
    if (confirm('Are you sure you want to clear the entire order? This action cannot be undone.')) {
        const formData = new FormData();
        formData.append('clearOrder', '1');
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('order-summary-box').innerHTML = '<p>No items added yet.</p>';
        })
        .catch(error => {
            console.error('Error clearing order:', error);
            alert('Failed to clear the order. Please try again.');
        });
    }
});

// Tab switching without page reload
document.querySelectorAll('.tab-link').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const page = this.getAttribute('data-page');
        
        // Remove active class from all tabs
        document.querySelectorAll('.tab-link').forEach(btn => btn.classList.remove('active'));
        // Add active class to clicked tab
        this.classList.add('active');
        
        // Load product grid content via AJAX
        fetch(page + '?ajax=1')
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newGrid = doc.getElementById('product-grid');
                if (newGrid) {
                    document.getElementById('product-grid').innerHTML = newGrid.innerHTML;
                }
            })
            .catch(error => console.error('Error loading tab:', error));
    });
});
</script>

</body>
</html>
