<?php
session_start();

$order_details = $_SESSION['last_order_details'] ?? null;

// Clear the temporary order details from the session after displaying
unset($_SESSION['last_order_details']);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gita Shop - Order Confirmed</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cart.css?v=1">
    <style>
        .confirmation-main {
            width: 90%;
            max-width: 800px;
            margin: 50px auto;
            text-align: center;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-top: 5px solid #4CAF50;
            /* Success Green */
        }

        .confirmation-main h2 {
            color: #4CAF50;
            font-size: 3em;
            margin-bottom: 10px;
        }

        .confirmation-main p {
            font-size: 1.2em;
            color: #555;
            margin-bottom: 20px;
        }

        .order-info {
            background-color: #f7f7f7;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }

        .order-info strong {
            color: var(--primary-color);
            display: inline-block;
            min-width: 150px;
        }

        .continue-shop-btn {
            background-color: var(--primary-color);
            color: white;
            display: inline-block;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        .continue-shop-btn:hover {
            background-color: #003366;
        }
    </style>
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
                <a href="cart.php" class="cart-link">🛒 Cart (0)</a>
            </nav>
        </div>
    </header>

    <main class="confirmation-main">
        <?php if ($order_details): ?>
            <h2>Order Confirmed! 🎉</h2>
            <p>Thank you for your devotion and purchase from GitaShop.</p>

            <div class="order-info">
                <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order_details['id']); ?></p>
                <p><strong>Total Amount:</strong> ₹<?php echo number_format($order_details['total']); ?></p>
                <p><strong>Confirmation sent to:</strong> <?php echo htmlspecialchars($order_details['contact']); ?></p>
                <p style="margin-top: 15px;">Your divine items are being prepared for dispatch.</p>
            </div>

        <?php else: ?>
            <h2 style="color: var(--accent-color);">Oops!</h2>
            <p>No recent order details were found. Please visit the shop to start a new order.</p>
        <?php endif; ?>

        <a href="Shop.php" class="continue-shop-btn">Continue Shopping</a>
    </main>
</body>

</html>