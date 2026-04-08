<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_name']) && !isset($_POST['action'])) {
    $name = $_POST['product_name'];
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];

    // Basic Validation
    if ($quantity <= 0) {
        $message = "Error: Quantity must be a positive number.";
    } else {
        $options = [];
        foreach ($_POST as $key => $value) {
            if (!in_array($key, ['product_name', 'price', 'quantity'])) {
                $options[$key] = htmlspecialchars($value);
            }
        }

        $item_options_string = empty($options) ? '' : '(' . implode(', ', array_values($options)) . ')';
        // Using a sanitized and URI-encoded name for a safer key
        $item_id = urlencode($name) . '_' . md5($item_options_string);

        $item = [
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
            'options' => $options,
            'item_options_string' => $item_options_string
        ];

        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$item_id] = $item;
        }

        $message = "Successfully added **{$quantity}x {$name}** to your cart.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_quantity') {
    $item_id = $_POST['item_id'] ?? null;
    $new_quantity = (int)($_POST['quantity'] ?? 0);

    if ($item_id && isset($_SESSION['cart'][$item_id])) {
        if ($new_quantity > 0) {
            $_SESSION['cart'][$item_id]['quantity'] = $new_quantity;
            $message = "Quantity for **" . htmlspecialchars($_SESSION['cart'][$item_id]['name']) . "** updated successfully.";
        } elseif ($new_quantity <= 0) {
            unset($_SESSION['cart'][$item_id]);
            $message = "Item **" . htmlspecialchars($_SESSION['cart'][$item_id]['name'] ?? 'unknown item') . "** removed from cart because quantity was set to zero.";
        }
    } else {
        $message = "Error: Item not found in cart or invalid request.";
    }

    header('Location: cart.php');
    exit();
}


if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['item_id'])) {
    $item_to_remove = $_GET['item_id'];
    if (isset($_SESSION['cart'][$item_to_remove])) {
        $removed_name = $_SESSION['cart'][$item_to_remove]['name'];
        unset($_SESSION['cart'][$item_to_remove]);
        $message = "Item **" . htmlspecialchars($removed_name) . "** successfully removed from cart.";
    }
    header('Location: cart.php');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $_SESSION['cart'] = [];
    $message = "Your shopping cart has been emptied.";
    // Redirect to prevent form resubmission
    header('Location: cart.php');
    exit();
}

$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += ($item['price'] * $item['quantity']);
}
// Shipping is now ₹50 for non-empty carts, which is fine
$shipping = $subtotal > 0 ? 50 : 0;
$grand_total = $subtotal + $shipping;

function format_price($price)
{
    return '₹' . number_format($price, 0);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>

<body>
    <div class="header">
        <div class="nav-container">
            <a href="Home.php" class="logo">GitaShop</a>
            <div class="nav">
                <a href="Home.php">Home</a>
                <a href="books.php">Books</a>
                <a href="murti.php">Murti</a>
                <a href="Shringhar.php">Shringhar</a>
                <a href="cart.php" class="cart-link active">🛒 Cart (<?php echo count($_SESSION['cart']); ?>)</a>
            </div>
        </div>
    </div>

    <div class="cart-main">
        <h2>Your Shopping Cart</h2>

        <?php if (isset($message)): ?>
            <div class="status-message">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-cart">
                <p>Your cart is empty. Time to find some divine treasures! 🙏</p>
                <a href="Books.php" class="continue-shopping-btn">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th style="width: 150px;">Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $item_id => $item): ?>
                                <tr>
                                    <td data-label="Product:">
                                        <span class="product-name-display"><?php echo htmlspecialchars($item['name']); ?></span>
                                        <?php if (!empty($item['item_options_string'])): ?>
                                            <span class="options-display"><?php echo htmlspecialchars($item['item_options_string']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-label="Price:"><?php echo format_price($item['price']); ?></td>

                                    <td data-label="Quantity:">
                                        <form action="cart.php" method="POST" class="quantity-update-form">
                                            <input type="hidden" name="action" value="update_quantity">
                                            <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($item_id); ?>">
                                            <input
                                                type="number"
                                                name="quantity"
                                                value="<?php echo $item['quantity']; ?>"
                                                min="1"
                                                class="quantity-input">
                                            <button type="submit" class="update-quantity-btn" title="Update Quantity">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td data-label="Subtotal:">
                                        <?php echo format_price($item['price'] * $item['quantity']); ?>
                                    </td>
                                    <td>
                                        <a href="cart.php?action=remove&item_id=<?php echo urlencode($item_id); ?>" class="remove-btn" onclick="return confirm('Are you sure you want to remove this item?');">Remove</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cart-summary">
                    <h3>Cart Summary</h3>
                    <div class="summary-line">
                        <span>Subtotal:</span>
                        <span class="price-value"><?php echo format_price($subtotal); ?></span>
                    </div>
                    <div class="summary-line">
                        <span>Shipping (Flat Rate):</span>
                        <span class="price-value"><?php echo format_price($shipping); ?></span>
                    </div>
                    <div class="summary-line total">
                        <span>Grand Total:</span>
                        <span class="price-value"><?php echo format_price($grand_total); ?></span>
                    </div>

                    <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                    <a href="cart.php?action=clear" class="clear-cart-btn" onclick="return confirm('Are you sure you want to clear your entire cart?');">Clear Cart</a>
                    <a href="Books.php" class="continue-shopping-btn">Continue Shopping</a>
                </div>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>