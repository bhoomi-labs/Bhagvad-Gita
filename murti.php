<?php
// CRITICAL FIX: Initialize the session to use $_SESSION variables for the cart
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Logic to get cart count for header (optional, but good practice)
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// === NEW PHP LOGIC FOR ACTIVE NAV CLASS START ===
// Get the current page filename (e.g., "murti.php")
$currentPage = basename($_SERVER['PHP_SELF']);

// Function to check if a link matches the current page and return the 'active' class
function getActiveClass($pageName, $currentPage) {
    // Note: Use 'Home.html' for the home link if the file extension matters
    return (strcasecmp($currentPage, $pageName) == 0) ? 'active' : '';
}
// === NEW PHP LOGIC FOR ACTIVE NAV CLASS END ===
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gita Shop - Divine Murtis</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="murti.css">

</head>

<body>
    <div class="header">
        <div class="nav-container">
            <a href="Shop.php" class="logo">GitaShop</a>
            <div class="nav">
                <a href="Home.html" class="<?php echo getActiveClass('Home.html', $currentPage); ?>">Home</a>
                <a href="Shop.php" class="<?php echo getActiveClass('Shop.php', $currentPage); ?>">Shop</a>
                <a href="books.php" class="<?php echo getActiveClass('books.php', $currentPage); ?>">Books</a>
                <a href="murti.php" class="<?php echo getActiveClass('murti.php', $currentPage); ?>">Murti</a>
                <a href="Shringhar.php" class="<?php echo getActiveClass('Shringhar.php', $currentPage); ?>">Shringhar</a>
                <a href="cart.php" class="<?php echo getActiveClass('cart.php', $currentPage); ?>">🛒 Cart (<?php echo $cart_count; ?>)</a>
            </div>
        </div>
    </div>

    <h2>Exquisite Deities and Idols</h2>

    <div class="product-grid">

        <div class="product-card">
            <div class="product-image-placeholder">
                <img id="krishnaMurtiimage" src="img/krishna murti.jpg" alt="Krishna Murti " style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            <h3>Krishna Murti</h3>
            <p class="price">₹3,500</p>
            <p class="description">A serene idol of Lord Krishna, ready for your divine adornments and daily worship.</p>
            <form action="cart.php" method="post" class="options">
                <input type="hidden" name="product_name" value="Krishna Murti">
                <input type="hidden" name="price" value="3500">

                <label for="krishna_material">Material:</label>
                <select id="krishna_material" name="material" required onchange="updateKrishnaMurtiimg()">
                    <option value="brass" data-image="img/krishna murti.jpg">Brass</option>
                    <option value="marble" data-image="img/marblemurti.png">Marble Dust</option>
                    <option value="resin" data-image="img/fiberresin.png">Fiber Resin</option>
                </select>
                <label for="krishna_size">Size (Inches):</label>
                <select id="krishna_size" name="size" required>
                    <option value="8">8"</option>
                    <option value="12">12"</option>
                    <option value="18">18"</option>
                </select>
                <label for="Kris_qty">Quantity:</label>
                <input type="number" id="Kris_qty" name="quantity" value="1" min="1" required>
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>

        <div class="product-card">
            <div class="product-image-placeholder">
                <img id="radhaKrishnaimage" src="img/radhakrishna murti.jpg" alt="Radha Krishna" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            <h3>Radha Krishna</h3>
            <p class="price">₹5,500</p>
            <p class="description">A beautiful depiction of the eternal love of Radha and Krishna, symbolizing divine union.</p>
            <form action="cart.php" method="post" class="options">
                <input type="hidden" name="product_name" value="Radha Krishna">
                <input type="hidden" name="price" value="5500">

                <label for="radha_krishna_style">Style:</label>
                <select id="radha_krishna_style" name="style" required onchange="updateRadhaKrishnaimg()">
                    <option value="standing" data-img="img/radhakrishna murti.jpg">Standing</option>
                    <option value="sitting" data-img="img/sitting img (1).jpg">Sitting</option>
                </select>
                <label for="radha_krishna_size">Size (Inches):</label>
                <select id="radha_krishna_size" name="size" required>
                    <option value="10">10"</option>
                    <option value="15">15"</option>
                </select>
                <label for="radh_qty">Quantity:</label>
                <input type="number" id="radh_qty" name="quantity" value="1" min="1" required>
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>

        <div class="product-card">
            <div class="product-img-placeholder">
                <img id="balGopalimg" src="img/bal gopal.jpg" alt="Bal Gopal" class="bal-gopal-fit" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            <h3>Bal Gopal Murti</h3>
            <p class="price">₹2,800</p>
            <p class="description">A charming idol of Krishna as a child (Bal Gopal), perfect for daily worship and care.</p>
            <form action="cart.php" method="post" class="options">
                <input type="hidden" name="product_name" value="Bal Gopal Murti">
                <input type="hidden" name="price" value="2800">

                <label for="gopal_pose">Pose:</label>
                <select id="gopal_pose" name="pose" required onchange="updateBalGopalimg()">
                    <option value="crawling" data-img="img/bal gopal.jpg">Crawling</option>
                    <option value="makkhan" data-img="img/butterpot.jpg">With Butter Pot</option>
                </select>
                <label for="gopal_size">Size (Inches):</label>
                <select id="gopal_size" name="size" required>
                    <option value="4">4"</option>
                    <option value="6">6"</option>
                </select>
                <label for="gopa_qty">Quantity:</label>
                <input type="number" id="gopa_qty" name="quantity" value="1" min="1" required>
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>

    </div>
</body>

</html>
<script>
    // NEW FUNCTION FOR BAL GOPAL MURTI
    function updateBalGopalimg() {
        const poseSelect = document.getElementById('gopal_pose');
        const selectedOption = poseSelect.options[poseSelect.selectedIndex];
        const newimgPath = selectedOption.getAttribute('data-img');
        const balGopalimg = document.getElementById('balGopalimg');

        if (balGopalimg && newimgPath) {
            balGopalimg.src = newimgPath;
            balGopalimg.alt = selectedOption.textContent + ' Bal Gopal Murti';
        }
    }

    // NEW FUNCTION FOR KRISHNA MURTI (Adjusted based on previous conversation for best fit)
    function updateKrishnaMurtiimg() {
        const materialSelect = document.getElementById('krishna_material');
        const selectedOption = materialSelect.options[materialSelect.selectedIndex];
        const newimgPath = selectedOption.getAttribute('data-img');
        const krishnaMurtiimg = document.getElementById('krishnaMurtiimg');

        if (krishnaMurtiimg) {
            // Clear any previous fit class (if you implemented the specific fit-top fix)
            krishnaMurtiimg.classList.remove('fit-top');
        }

        if (krishnaMurtiimg && newimgPath) {
            krishnaMurtiimg.src = newimgPath;
            krishnaMurtiimg.alt = selectedOption.textContent + ' Krishna Murti';

            // Re-apply specific fit for Fiber Resin if needed
            if (selectedOption.value === 'resin') {
                krishnaMurtiimg.classList.add('fit-top');
            }
        }
    }

    // EXISTING FUNCTION (kept for context)
    function updateRadhaKrishnaimg() {
        const styleSelect = document.getElementById('radha_krishna_style');
        const selectedOption = styleSelect.options[styleSelect.selectedIndex];
        const newimgPath = selectedOption.getAttribute('data-img');
        const radhaKrishnaimg = document.getElementById('radhaKrishnaimage'); // Note: ID in HTML is radhaKrishnaimage

        if (radhaKrishnaimg && newimgPath) {
            radhaKrishnaimg.src = newimgPath;
            radhaKrishnaimg.alt = selectedOption.textContent + ' Radha Krishna Murti';
        }
    }

    // UPDATED window.onload to include ALL dynamic updates
    window.onload = function() {
        // Call functions for all products that need img updates on load
        updateRadhaKrishnaimg();
        updateKrishnaMurtiimg();
        updateBalGopalimg();
    };
</script>