<?php
// Define the current page for active navigation highlighting
$currentPage = basename($_SERVER['PHP_SELF']);

// Function to check if a link matches the current page and return the 'active' class
function getActiveClass($pageName, $currentPage) {
    // Check if the current page filename (case-insensitive) matches the link's filename
    return (strcasecmp($currentPage, $pageName) == 0) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gita Shop - Sacred Books</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="books.css">
    <style>
        /* Styles needed for the header/nav to function properly with books.css */
        :root {
            --primary-color: #000080;
            /* Dark Blue */
            --secondary-color: #FFD700;
            /* Gold/Yellow */
            --accent-color: #FFA500;
            /* Orange for contrast/buttons */
            --text-color: #333;
            --light-bg: #FFFFFF;
        }

        .header {
            background-color: var(--primary-color);
            padding: 20px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.2em;
            color: var(--secondary-color);
            text-decoration: none;
        }

        .nav a {
            margin-left: 30px;
            text-decoration: none;
            color: white;
            font-weight: 500;
            font-size: 1.1em;
            padding: 5px 10px;
            transition: color 0.3s, background-color 0.3s;
            border-radius: 5px;
        }

        .nav a:hover {
            color: var(--secondary-color);
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        /* === ACTIVE NAV STYLES (ADDED HERE TO MATCH SHOP/MURTI) === */
        .nav a.active {
            color: var(--secondary-color); 
            background-color: rgba(255, 255, 255, 0.2); 
            font-weight: 700; 
            /* This adds the yellow underline */
            border-bottom: 3px solid var(--secondary-color);
            pointer-events: none; 
        }
        /* ========================================================= */
    </style>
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
                <a href="cart.php" class="<?php echo getActiveClass('cart.php', $currentPage); ?>">🛒 Cart</a>
            </div>
        </div>
    </div>

    <h2>Sacred Texts and Scriptures</h2>

    <div class="product-grid">

        <div class="product-card">
            <div class="product" img-placeholder">
                <img src="img/bhagvatgita.png" alt="Bhagvad Gita Book" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            <h3>Bhagvad Gita</h3>
            <p class="price">₹250</p>
            <p class="description">The ultimate guide to Karma, Dharma, and Moksha. Essential reading for spiritual seekers.</p>
            <form action="cart.php" method="post" class="options">
                <input type="hidden" name="product_name" value="Bhagvad Gita As It Is">
                <input type="hidden" name="price" value="250">
                <label for="gita_language">Language:</label>
                <select id="gita_language" name="language" required>
                    <option value="English">English</option>
                    <option value="Hindi">Hindi</option>
                    <option value="Gujarati">Gujarati</option>
                </select>
                <label for="gita_qty">Quantity:</label>
                <input type="number" id="gita_qty" name="quantity" value="1" min="1" required>
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>

        <div class="product-card">
            <div class="product" img-placeholder">
                <img src="img/garudpuran.png" alt="Garud Puran Book" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            <h3>Garud Puran</h3>
            <p class="price">₹300</p>
            <p class="description">A sacred text on life, death, and the afterlife, detailing philosophical insights on existence.</p>
            <form action="cart.php" method="post" class="options">
                <input type="hidden" name="product_name" value="Garud Puran">
                <input type="hidden" name="price" value="300">
                <label for="garud_edition">Edition:</label>
                <select id="garud_edition" name="edition" required>
                    <option value="Pocket Edition">Pocket Edition</option>
                    <option value="Deluxe Hardcover">Deluxe Hardcover</option>
                </select>
                <label for="garud_qty">Quantity:</label>
                <input type="number" id="garud_qty" name="quantity" value="1" min="1" required>
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>

        <div class="product-card">
            <div class="product" img-placeholder">
                <img src="img/ramayan.png" alt="Ramayan Book" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            <h3>Ramayan</h3>
            <p class="price">₹350</p>
            <p class="description">The epic journey of Lord Rama and his divine teachings on duty, sacrifice, and righteousness.</p>
            <form action="cart.php" method="post" class="options">
                <input type="hidden" name="product_name" value="Ramayan">
                <input type="hidden" name="price" value="350">
                <label for="ramayan_cover">Cover:</label>
                <select id="ramayan_cover" name="cover" required>
                    <option value="Soft Cover">Soft Cover</option>
                    <option value="Hard Cover">Hard Cover</option>
                </select>
                <label for="ramayan_qty">Quantity:</label>
                <input type="number" id="ramayan_qty" name="quantity" value="1" min="1" required>
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>

        <div class="product-card">
            <div class="product" img-placeholder">
                <img src="img/bhagvat puran.png" alt="Bhagvad Puran Book" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            <h3>Bhagvad Puran</h3>
            <p class="price">₹400</p>
            <p class="description">Stories and teachings of Lord Krishna and his incarnations, highlighting devotion (Bhakti).</p>
            <form action="cart.php" method="post" class="options">
                <input type="hidden" name="product_name" value="Bhagvad Puran">
                <input type="hidden" name="price" value="400">
                <label for="bpuran_language">Language:</label>
                <select id="bpuran_language" name="language" required>
                    <option value="Sanskrit/English">Sanskrit/English</option>
                    <option value="English Only">English Only</option>
                </select>
                <label for="bpuran_qty">Quantity:</label>
                <input type="number" id="bpuran_qty" name="quantity" value="1" min="1" required>
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>

        <div class="product-card">
            <div class="product" img-placeholder">
                <img src="img/mahabharat book.png" alt="Mahabharata Book" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            <h3>Mahabharata</h3>
            <p class="price">₹550</p>
            <p class="description">The grand epic of Kurukshetra and the righteous path, a comprehensive guide to human life.</p>
            <form action="cart.php" method="post" class="options">
                <input type="hidden" name="product_name" value="Mahabharata">
                <input type="hidden" name="price" value="550">
                <label for="maha_version">Version:</label>
                <select id="maha_version" name="version" required>
                    <option value="Full Text (12 Vol.)">Full Text (12 Vol.)</option>
                    <option value="Abridged">Abridged</option>
                </select>
                <label for="maha_qty">Quantity:</label>
                <input type="number" id="maha_qty" name="quantity" value="1" min="1" required>
                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
            </form>
        </div>

    </div>
</body>

</html>