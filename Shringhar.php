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
    <title>Gita Shop - Divine Shringhar</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="shringhar.css?v=5">

</head>

<body>
    <header class="header">
        <div class="nav-container">
            <a href="Shop.php" class="logo">GitaShop</a>
            <nav class="nav">
                <a href="Home.html" class="<?php echo getActiveClass('Home.html', $currentPage); ?>">Home</a>
                <a href="Shop.php" class="<?php echo getActiveClass('Shop.php', $currentPage); ?>">Shop</a>
                <a href="books.php" class="<?php echo getActiveClass('books.php', $currentPage); ?>">Books</a>
                <a href="murti.php" class="<?php echo getActiveClass('murti.php', $currentPage); ?>">Murti</a>
                <a href="Shringhar.php" class="<?php echo getActiveClass('Shringhar.php', $currentPage); ?>">Shringhar</a>
                <a href="cart.php" class="<?php echo getActiveClass('cart.php', $currentPage); ?>">🛒 Cart</a>
            </nav>
        </div>
    </header>
    <main>
        <h2>Divine Adornments (Shringhar)</h2>

        <div class="product-grid">

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="bajuimg" src="img/bajubandh.jpeg" alt="Armlet Small">
                </div>
                <h3>Bajubandh (Armlet)</h3>
                <p class="price">₹1200</p>
                <p class="description">Elegant golden armlet crafted for divine grace, perfect for arm adornment.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="1200">
                    <input type="hidden" name="product_name" value="Bajubandh (Armlet)">
                    <label for="baju_size">Size (cm):</label>
                    <select id="baju_size" name="size" required onchange="updateBajuimg()">
                        <option value="small" data-img="img/medium armlet.png">S (4-6cm)</option>
                        <option value="medium" data-img="img/small armlet.png">M (7-9cm)</option>
                    </select>
                    <label for="baju_qty">Quantity:</label>
                    <input type="number" id="baju_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="tilakimg" src="img/tilak.jpg" alt="Designer Tilak Set">
                </div>
                <h3>Designer Tilak Set</h3>
                <p class="price">₹800</p>
                <p class="description">A sacred tilak set for traditional deity adornment, complete with tools and powders.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="800">
                    <input type="hidden" name="product_name" value="Designer Tilak Set">
                    <label for="tilak_color">Primary Color:</label>
                    <select id="tilak_color" name="color" required onchange="updateTilakimg()">
                        <option value="red" data-img="img/tilak.jpg">Red</option>
                        <option value="white" data-img="img/white_sandal_tilak.png">White/Sandal</option>
                        <option value="yellow" data-img="img/kesar_tilak.jpg">Yellow/Kesar</option>
                    </select>
                    <label for="tilak_qty">Quantity:</label>
                    <input type="number" id="tilak_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="pagdiimg" src="img/Pagadi-Safa.jpeg" alt="Red/Gold Safa/Pagdi">
                </div>
                <h3>Safa / Pagdi (Turban)</h3>
                <p class="price">₹2500</p>
                <p class="description">Handcrafted turban for festive deity attire, available in various colors.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="2500">
                    <input type="hidden" name="product_name" value="Safa / Pagdi (Turban)">
                    <label for="safa_color">Color:</label>
                    <select id="safa_color" name="color" required onchange="updatePagdiimg()">
                        <option value="red" data-img="img/Pagadi- Safa.jpeg">Red/Gold</option>
                        <option value="green" data-img="img/greensilver pagdi.png">Green/Silver</option>
                        <option value="blue" data-img="img/blue peacock.jpg">Blue/Peacock</option>
                    </select>
                    <label for="safa_qty">Quantity:</label>
                    <input type="number" id="safa_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="mugatimg" src="img/diamondmukut.png" alt="3&quot; Diamond Mugat (Crown)">
                </div>
                <h3>Diamond Mugat (Crown)</h3>
                <p class="price">₹2800</p>
                <p class="description">Sparkling crown that adds royal charm to your deity, studded with stones.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="2800">
                    <input type="hidden" name="product_name" value="Diamond Mugat (Crown)">
                    <label for="mugat_size">Size (Inches):</label>
                    <select id="mugat_size" name="size" required onchange="updateMugatimg()">
                        <option value="3" data-img="img/diamondmukut.png">3"</option>
                        <option value="5" data-img="img/diamondmugat.png">5"</option>
                    </select>
                    <label for="mugat_qty">Quantity:</label>
                    <input type="number" id="mugat_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="product-main-img" src="img/diamond mala.jpeg" alt="Short Diamond Mala">
                </div>
                <h3>Diamond Mala (Necklace)</h3>
                <p class="price">₹2300</p>
                <p class="description">Dazzling necklace for divine decoration, adding a brilliant sparkle.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="2300">
                    <input type="hidden" name="product_name" value="Diamond Mala (Necklace)">
                    <label for="dmala_length">Length:</label>
                    <select id="dmala_length" name="length" required onchange="updateProductimg()">
                        <option value="short" data-img="img/short diamond mala.png">Short</option>
                        <option value="long" data-img="img/long diamond mala.png">Long</option>
                    </select>
                    <label for="dmala_qty">Quantity:</label>
                    <input type="number" id="dmala_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="motiMalaimg" src="img/small moti mala.png" alt="Small Pearl Moti ni Mala">
                </div>
                <h3>Moti ni Mala (Pearl Garland)</h3>
                <p class="price">₹1600</p>
                <p class="description">Beautiful pearl garland symbolizing purity and devotion.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="1600">
                    <input type="hidden" name="product_name" value="Moti ni Mala (Pearl Garland)">
                    <label for="moti_type">Bead Type:</label>
                    <select id="moti_type" name="type" required onchange="updateMotiMalaimg()">
                        <option value="small" data-img="img/small moti mala.png">Small Pearl</option>
                        <option value="large" data-img="img/large moti mala.png">Large Pearl</option>
                    </select>
                    <label for="moti_qty">Quantity:</label>
                    <input type="number" id="moti_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="kanthaimg" src="img/red kantha.jpeg" alt="Kantha Mala">
                </div>
                <h3>Kantha Mala</h3>
                <p class="price">₹1800</p>
                <p class="description">Traditional beaded mala enhancing divine presence, worn close to the neck.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="1800">
                    <input type="hidden" name="product_name" value="Kantha Mala">
                    <label for="kantha_color">Bead Color:</label>
                    <select id="kantha_color" name="color" required onchange="updateKanthaimg()">
                        <option value="red and green" data-img="img/red and green mala.png">Red and Green</option>
                        <option value="pure gold" data-img="img/pure gold look mala.png">Pure Gold Look</option>
                    </select>
                    <label for="kantha_qty">Quantity:</label>
                    <input type="number" id="kantha_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="vanshiimg" src="img/gold plated.png" alt="Gold Plated Vanshi & Chadi Set">
                </div>
                <h3>Vanshi & Chadi Set</h3>
                <p class="price">₹1400</p>
                <p class="description">Elegant flute (Vanshi) and stick (Chadi) set for Krishna idol, often gold polished.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="1400">
                    <input type="hidden" name="product_name" value="Vanshi & Chadi Set">
                    <label for="vanshi_finish">Finish:</label>
                    <select id="vanshi_finish" name="finish" required onchange="updateVanshiimg()">
                        <option value="gold" data-img="img/gold plated.png">Gold Plated</option>
                        <option value="silver" data-img="img/silver plated.png">Silver Plated</option>
                    </select>
                    <label for="vanshi_qty">Quantity:</label>
                    <input type="number" id="vanshi_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="kundalimg" src="img/kundal_default.png" alt="Jhumka Kaan na Kundal (Earrings)">
                </div>
                <h3>Kaan na Kundal (Earrings)</h3>
                <p class="price">₹900</p>
                <p class="description">Graceful earrings that complete the deity’s look, available in different styles.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="900">
                    <input type="hidden" name="product_name" value="Kaan na Kundal (Earrings)">
                    <label for="kundal_style">Style:</label>
                    <select id="kundal_style" name="style" required onchange="updateKundalimg()">
                        <option value="jhumka" data-img="img/jumka.png">Jhumka</option>
                        <option value="stud" data-img="img/stud.png">Stud</option>
                    </select>
                    <label for="kundal_qty">Quantity:</label>
                    <input type="number" id="kundal_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="chashmaimg" src="img/gold frame.png" alt="Bhagwan na Chashma Gold">
                </div>
                <h3>Bhagwan na Chashma</h3>
                <p class="price">₹750</p>
                <p class="description">Tiny spectacles to bring a divine and adorable touch to your Bal Gopal idol.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="750">
                    <input type="hidden" name="product_name" value="Bhagwan na Chashma">
                    <label for="chashma_frame">Frame Color:</label>
                    <select id="chashma_frame" name="frame" required onchange="updateChashmaimg()">
                        <option value="gold" data-img="img/gold frame.png">Gold</option>
                        <option value="silver" data-img="img/silver frame.png">Silver</option>
                    </select>
                    <label for="chashma_qty">Quantity:</label>
                    <input type="number" id="chashma_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

            <div class="product-card">
                <div class="product-img-placeholder">
                    <img id="peacockCrownimg" src="img/premium crown.png" alt="Premium Peacock Crown">
                </div>
                <h3>Peacock Crown</h3>
                <p class="price">₹2700</p>
                <p class="description">Vibrant peacock feather crown — Lord Krishna’s favorite, symbolizing beauty and grace.</p>
                <form action="cart.php" method="post" class="options">
                    <input type="hidden" name="price" value="2700">

                    <input type="hidden" name="product_name" value="Peacock Crown">
                    <label for="peacock_quality">Feather Quality:</label>
                    <select id="peacock_quality" name="quality" required onchange="updatePeacockCrownimg()">
                        <option value="premium" data-img="img/premium crown.png">Premium</option>
                        <option value="standard" data-img="img/standard crown.png">Standard</option>
                    </select>
                    <label for="peacock_qty">Quantity:</label>
                    <input type="number" id="peacock_qty" name="quantity" value="1" min="1" required>
                    <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                </form>
            </div>

        </div>
    </main>

    <script>
        // 1. Function for the Safa / Pagdi product
        function updatePagdiimg() {
            const colorSelect = document.getElementById('safa_color');
            const selectedOption = colorSelect.options[colorSelect.selectedIndex];
            const newimgUrl = selectedOption.getAttribute('data-img');
            const pagdiimg = document.getElementById('pagdiimg');

            if (pagdiimg && newimgUrl) {
                pagdiimg.src = newimgUrl;
                pagdiimg.alt = selectedOption.textContent + ' Safa/Pagdi';
            }
        }

        // 2. Function for the Diamond Mala product
        function updateProductimg() {
            const lengthSelect = document.getElementById('dmala_length');
            const selectedOption = lengthSelect.options[lengthSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const mainimg = document.getElementById('product-main-img');

            if (mainimg && newimgPath) {
                mainimg.src = newimgPath;
                mainimg.alt = selectedOption.textContent + ' Diamond Mala';
            }
        }

        // 3. Function for the Kantha Mala product
        function updateKanthaimg() {
            const colorSelect = document.getElementById('kantha_color');
            const selectedOption = colorSelect.options[colorSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const kanthaimg = document.getElementById('kanthaimg');

            if (kanthaimg && newimgPath) {
                kanthaimg.src = newimgPath;
                kanthaimg.alt = selectedOption.textContent + ' Kantha Mala';
            }
        }

        // 4. Function for the Vanshi & Chadi Set product
        function updateVanshiimg() {
            const finishSelect = document.getElementById('vanshi_finish');
            const selectedOption = finishSelect.options[finishSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const vanshiimg = document.getElementById('vanshiimg');

            if (vanshiimg && newimgPath) {
                vanshiimg.src = newimgPath;
                vanshiimg.alt = selectedOption.textContent + ' Vanshi & Chadi Set';
            }
        }

        // 5. Function for the Moti ni Mala (Pearl Garland) product
        function updateMotiMalaimg() {
            const typeSelect = document.getElementById('moti_type');
            const selectedOption = typeSelect.options[typeSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const motiMalaimg = document.getElementById('motiMalaimg');

            if (motiMalaimg && newimgPath) {
                motiMalaimg.src = newimgPath;
                motiMalaimg.alt = selectedOption.textContent + ' Moti ni Mala';
            }
        }

        // 6. Function for the Diamond Mugat product
        function updateMugatimg() {
            const sizeSelect = document.getElementById('mugat_size');
            const selectedOption = sizeSelect.options[sizeSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const mugatimg = document.getElementById('mugatimg');

            if (mugatimg && newimgPath) {
                mugatimg.src = newimgPath;
                mugatimg.alt = selectedOption.textContent + ' Diamond Mugat (Crown)';
            }
        }

        // 7. Function for the Bajubandh (Armlet) product
        function updateBajuimg() {
            const sizeSelect = document.getElementById('baju_size');
            const selectedOption = sizeSelect.options[sizeSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const bajuimg = document.getElementById('bajuimg');

            if (bajuimg && newimgPath) {
                bajuimg.src = newimgPath;
                bajuimg.alt = selectedOption.textContent + ' Bajubandh (Armlet)';
            }
        }

        // 8. Function for the Kaan na Kundal (Earrings) product
        function updateKundalimg() {
            const styleSelect = document.getElementById('kundal_style');
            const selectedOption = styleSelect.options[styleSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const kundalimg = document.getElementById('kundalimg');

            if (kundalimg && newimgPath) {
                kundalimg.src = newimgPath;
                kundalimg.alt = selectedOption.textContent + ' Kaan na Kundal (Earrings)';
            }
        }

        // 9. Function for the Bhagwan na Chashma product
        function updateChashmaimg() {
            const frameSelect = document.getElementById('chashma_frame');
            const selectedOption = frameSelect.options[frameSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const chashmaimg = document.getElementById('chashmaimg');

            if (chashmaimg && newimgPath) {
                chashmaimg.src = newimgPath;
                chashmaimg.alt = selectedOption.textContent + ' Bhagwan na Chashma';
            }
        }

        // 10. Function for the Peacock Crown product
        function updatePeacockCrownimg() {
            const qualitySelect = document.getElementById('peacock_quality');
            const selectedOption = qualitySelect.options[qualitySelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const peacockCrownimg = document.getElementById('peacockCrownimg');

            if (peacockCrownimg && newimgPath) {
                peacockCrownimg.src = newimgPath;
                peacockCrownimg.alt = selectedOption.textContent + ' Peacock Crown';
            }
        }

        // 11. Function for the Designer Tilak Set product
        function updateTilakimg() {
            const colorSelect = document.getElementById('tilak_color');
            const selectedOption = colorSelect.options[colorSelect.selectedIndex];
            const newimgPath = selectedOption.getAttribute('data-img');
            const tilakimg = document.getElementById('tilakimg');

            if (tilakimg && newimgPath) {
                tilakimg.src = newimgPath;
                tilakimg.alt = selectedOption.textContent + ' Designer Tilak Set';
            }
        }


        // Ensure ALL dynamic functions run on page load to set the default imgs correctly
        window.onload = function() {
            updatePagdiimg();
            updateProductimg();
            updateKanthaimg();
            updateVanshiimg();
            updateMotiMalaimg();
            updateMugatimg();
            updateBajuimg();
            updateKundalimg();
            updateChashmaimg();
            updatePeacockCrownimg();

            // Calling the new function to set the default image on load
            updateTilakimg();
        };
    </script>
</body>

</html>