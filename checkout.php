<?php
session_start();

$SHIPPING_FEE = 150;

// Check if the cart is empty. If so, redirect back to the cart page.
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// --- Recalculate Cart Totals from Session Data ---
$cart_subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    // Calculates total using the secure price stored in the session
    $cart_subtotal += $item['price'] * $item['quantity'];
}

$shipping = $cart_subtotal > 0 ? $SHIPPING_FEE : 0;
$grand_total = $cart_subtotal + $shipping;


// --- Order Submission Handling ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // *** Validation and Payment Gateway integration goes here in a real application ***

    // Simulate successful order placement
    $order_id = "GITA-" . time() . rand(100, 999);
    $_SESSION['last_order_details'] = [
        'id' => $order_id,
        'total' => $grand_total,
        'items' => $_SESSION['cart'],
        // Store submitted address/contact info for confirmation page
        'contact' => htmlspecialchars($_POST['email']),
    ];

    // Clear the cart session data
    $_SESSION['cart'] = [];

    header("Location: confirmation.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gita Shop - Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cart.css?v=1">
    <link rel="stylesheet" href="checkout.css?v=1">
</head>

<body>
    <header class="header">
        <div class="nav-container">
            <a href="Shop.php" class="logo">GitaShop</a>
            <nav class="nav">
                <a href="Home.html">Home</a>
                <a href="Shop.php">Shop</a>
                <a href="books.php">Books</a>
                <a href="murti.php">Murti</a>
                <a href="Shringhar.php">Shringhar</a>
                <a href="cart.php" class="cart-link">🛒 Cart (<?php echo count($_SESSION['cart']); ?>)</a>
            </nav>
        </div>
    </header>

    <main class="checkout-main">
        <h2>Secure Checkout</h2>

        <form action="checkout.php" method="post" class="checkout-grid">

            <div class="shipping-details">
                <h3>1. Contact & Shipping Information</h3>

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>

                <div class="form-group">
                    <label for="address">Shipping Address *</label>
                    <input type="text" id="address" name="address" placeholder="Street Address, Apt/Unit" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    <div class="form-group">
                        <label for="state">State / Province *</label>
                        <input type="text" id="state" name="state" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="zip">Zip / Postal Code *</label>
                        <input type="text" id="zip" name="zip" required>
                    </div>
                    <div class="form-group">
                        <label for="country">Country *</label>
                        <select id="country" name="country" required>
                            <option value="India">India</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>

                <h3>2. Payment Method</h3>
                <div class="payment-options">
                    <div class="payment-option">
                        <input type="radio" id="cod" name="payment_method" value="COD" checked required>
                        <label for="cod">Cash on Delivery (COD)</label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" id="upi" name="payment_method" value="UPI">
                        <label for="upi">UPI / Net Banking</label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" id="card" name="payment_method" value="Card">
                        <label for="card">Credit/Debit Card</label>
                    </div>
                </div>

            </div>

            <div class="order-summary">
                <h3>Order Summary (<?php echo count($_SESSION['cart']); ?> Items)</h3>

                <div class="summary-details">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="item-line">
                            <span class="item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                            <span class="item-qty">x<?php echo $item['quantity']; ?></span>
                            <span class="item-total">₹<?php echo number_format($item['price'] * $item['quantity']); ?></span>
                        </div>
                        <?php if (!empty($item['options_string'])): ?>
                            <small class="item-options"><?php echo $item['options_string']; ?></small>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="summary-breakdown">
                    <div class="breakdown-line">
                        <span>Cart Subtotal:</span>
                        <span class="price-value">₹<?php echo number_format($cart_subtotal); ?></span>
                    </div>
                    <div class="breakdown-line">
                        <span>Shipping Fee:</span>
                        <span class="price-value"><?php echo $shipping > 0 ? '₹' . number_format($shipping) : 'FREE'; ?></span>
                    </div>

                    <div class="breakdown-line grand-total">
                        <strong>Grand Total:</strong>
                        <strong class="price-value">₹<?php echo number_format($grand_total); ?></strong>
                    </div>
                </div>

                <button type="submit" name="place_order" class="place-order-btn">Place Order</button>
            </div>

        </form>
    </main>
</body>

</html>