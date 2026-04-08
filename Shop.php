<?php
// === NEW PHP LOGIC FOR ACTIVE NAV CLASS START ===
// Check if the current file is being executed as PHP (which it is)
// We don't need session_start() here unless you plan to use cart data on this page.
// However, the current logic relies on it being a .php file.

// Get the current page filename (e.g., "Shop.php")
$currentPage = basename($_SERVER['PHP_SELF']);

// Function to check if a link matches the current page and return the 'active' class
function getActiveClass($pageName, $currentPage)
{
    // strcasecmp compares strings case-insensitively
    return (strcasecmp($currentPage, $pageName) == 0) ? 'active' : '';
}
// === NEW PHP LOGIC FOR ACTIVE NAV CLASS END ===
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gita Shop - Home of Divine Essentials</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #000080;
            /* Dark Blue - Divine and strong */
            --secondary-color: #FFD700;
            /* Gold/Yellow - Royal and auspicious */
            --accent-color: #A52A2A;
            /* Deep Red/Brown - Earthen, Traditional contrast */
            --button-color: #B22222;
            /* A richer, more prominent deep red for buttons */
            --text-color: #333;
            --light-bg: #FFFFFF;
            --smooth-transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            /* Smooth animation curve */
        }

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-color);
            line-height: 1.6;

            /* Set the background image (Earthy/Divine theme) */
            background-image: url('img/blue-painted.jpeg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center center;
        }

        /* OVERLAY for contrast: Fixed position with slightly darker tint */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* Semi-transparent off-white overlay for better text legibility over the image */
            background-color: rgba(250, 250, 255, 0.85);
            z-index: -1;
        }

        /* --- HEADER STYLES --- */
        .header {
            background-color: var(--primary-color);
            padding: 20px 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 10;
        }

        .nav-container {
            width: 90%;
            max-width: 1400px;
            /* 🌟 Increased max-width for nav */
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.5em;
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .nav a {
            margin-left: 35px;
            text-decoration: none;
            color: white;
            font-weight: 400;
            font-size: 1.15em;
            padding: 8px 12px;
            transition: var(--smooth-transition);
            border-radius: 5px;
        }

        .nav a:hover {
            color: var(--secondary-color);
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* --- ACTIVE/CURRENT PAGE STYLES --- */
        .nav a.active {
            /* Retain Gold color and correct background */
            color: var(--secondary-color);
            background-color: rgba(255, 255, 255, 0.2);
            font-weight: 700;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);

            /* === CRITICAL FIX: Add the yellow underline border === */
            border-bottom: 3px solid var(--secondary-color);

            pointer-events: none;
        }

        /* --- END ACTIVE/CURRENT PAGE STYLES --- */

        /* --- HERO SECTION STYLES --- */
        .hero-section {
            position: relative;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin-bottom: 50px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
            width: 100%;
        }

        .hero-content {
            background-color: rgba(0, 0, 0, 0.5);
            padding: 40px 60px;
            border-radius: 15px;
            max-width: 700px;
            margin: 0 auto;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary-color);
            font-size: 3.5em;
            margin: 0 0 15px 0;
            text-shadow: 0 0 10px rgba(0, 0, 0, 0.8);
        }

        .hero-content .intro-text {
            font-size: 1.3em;
            color: #fff;
            margin-bottom: 30px;
            font-weight: 300;
            line-height: 1.5;
        }

        .hero-button {
            display: inline-block;
            background-color: var(--button-color);
            color: white;
            padding: 15px 35px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.2em;
            transition: var(--smooth-transition);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .hero-button:hover {
            background-color: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
        }

        /* --- MAIN CONTAINER & ZIG-ZAG FEATURE STYLES --- */
        .container {
            width: 95%;
            /* 🌟 Wider container to use more screen space */
            max-width: 1600px;
            /* 🌟 Significantly increased max-width */
            margin: 40px auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--primary-color);
            font-size: 2.5em;
            margin: 40px 0 60px;
            border-bottom: 3px solid var(--accent-color);
            display: inline-block;
            padding-bottom: 10px;
        }

        .feature-row {
            display: flex;
            align-items: center;
            gap: 80px;
            /* 🌟 Increased gap for more space between larger elements */
            margin-bottom: 100px;
            /* 🌟 Increased margin for more separation between rows */
            text-align: left;
            padding: 0 20px;
            /* 🌟 Added padding to the sides of the row within the container */
        }

        .feature-row.reverse {
            flex-direction: row-reverse;
        }

        .feature-image {
            flex: 1;
            max-width: 60%;
            /* 🌟 Image takes more space in the row */
            height: 500px;
            /* 🌟 Significantly increased height for larger images */
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            /* 🌟 More prominent shadow */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .feature-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease-in-out;
        }

        .feature-image:hover img {
            transform: scale(1.08);
            /* 🌟 Slightly more pronounced hover effect */
        }

        .feature-content {
            flex: 1;
            max-width: 40%;
            /* 🌟 Content takes less space to make image bigger */
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            /* 🌟 Align text to start for non-reversed rows */
        }

        .feature-row.reverse .feature-content {
            align-items: flex-end;
            /* 🌟 Align text to end for reversed rows */
        }

        .feature-content h3 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-color);
            font-size: 2.8em;
            /* 🌟 Slightly larger heading */
            margin-top: 0;
            margin-bottom: 20px;
            /* Increased margin */
            border-left: 5px solid var(--accent-color);
            padding-left: 15px;
        }

        .feature-row.reverse .feature-content h3 {
            border-left: none;
            border-right: 5px solid var(--accent-color);
            padding-left: 0;
            padding-right: 15px;
            text-align: right;
        }

        .feature-content p {
            font-size: 1.2em;
            /* 🌟 Slightly larger paragraph text */
            color: #555;
            margin-bottom: 30px;
            max-width: 500px;
            /* Constrain paragraph width for better readability */
        }

        .feature-row.reverse .feature-content p {
            text-align: right;
        }

        .feature-content a {
            display: inline-block;
            padding: 16px 40px;
            /* 🌟 Slightly larger buttons */
            background-color: var(--button-color);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2em;
            /* 🌟 Slightly larger button text */
            transition: var(--smooth-transition);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .feature-content a:hover {
            background-color: var(--accent-color);
            transform: scale(1.05);
        }

        /* --- Media Queries for Responsiveness (Single column on mobile) --- */
        @media (max-width: 1100px) {

            /* Adjusted breakpoint for larger layout */
            .feature-row,
            .feature-row.reverse {
                flex-direction: column;
                gap: 40px;
                /* Adjusted gap for vertical layout */
                margin-bottom: 80px;
                /* Increased margin for more separation between rows */
                text-align: center;
                padding: 0 15px;
            }

            .feature-image,
            .feature-content {
                max-width: 100%;
                width: 100%;
                height: auto;
            }

            .feature-image {
                height: 350px;
                /* Adjusted height for tablet/smaller screens */
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            }

            .feature-content h3 {
                border-left: none;
                border-right: none;
                padding-left: 0;
                padding-right: 0;
                text-align: center;
                border-bottom: 3px solid var(--accent-color);
                padding-bottom: 10px;
                font-size: 2.2em;
            }

            .feature-row.reverse .feature-content h3 {
                text-align: center;
            }

            .feature-content p {
                text-align: center;
                max-width: 700px;
                /* Allow paragraphs to be wider on smaller screens */
                margin-left: auto;
                margin-right: auto;
                font-size: 1.1em;
            }

            .feature-content a {
                padding: 14px 30px;
                font-size: 1.1em;
            }

            .feature-content {
                align-items: center;
                /* Center content block on mobile */
            }

            .feature-row.reverse .feature-content {
                align-items: center;
                /* Center content block on mobile */
            }
        }

        @media (max-width: 600px) {
            .feature-image {
                height: 250px;
                /* Smaller height for small mobile screens */
            }

            .hero-content h1 {
                font-size: 2.5em;
            }

            .hero-content .intro-text {
                font-size: 1.1em;
            }

            .hero-button {
                padding: 12px 25px;
                font-size: 1em;
            }

            .section-title {
                font-size: 2em;
                margin-bottom: 40px;
            }

            .feature-content h3 {
                font-size: 1.8em;
            }

            .feature-content p {
                font-size: 1em;
            }

            .feature-content a {
                font-size: 1em;
            }
        }
    </style>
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

    <section class="hero-section">

        <div class="hero-content">
            <h1>Embrace the Divine Path</h1>
            <p class="intro-text">
                Welcome to your spiritual sanctuary. Discover sacred texts, exquisite idols, and beautiful adornments to deepen your devotion and enhance your worship.
            </p>
            <a href="murti.php" class="hero-button">Start Your Journey</a>
        </div>
    </section>

    <main class="container">
        <h2 class="section-title">Our Sacred Offerings</h2>

        <div class="feature-row">
            <div class="feature-image">
                <img src="img/home1.jpeg" alt="A closed copy of the Bhagavad Gita">
            </div>
            <div class="feature-content">
                <h3>📖 Books & Wisdom</h3>
                <p>Discover the ultimate wisdom of the **Vedas** and **Puranas**. Find essential texts like the **Bhagavad Gita** that guide your path to Karma, Dharma, and Moksha. Our collection features authentic translations and commentaries.</p>
                <a href="books.php">Explore Wisdom</a>
            </div>
        </div>

        <div class="feature-row reverse">
            <div class="feature-image">
                <img src="img/home2.jpeg" alt="A detailed brass idol of Lord Krishna">
            </div>
            <div class="feature-content">
                <h3>✨ Divine Murtis</h3>
                <p>Bring the divine presence into your home with our collection of exquisitely crafted idols. Featuring serene **Krishna Murtis** and the eternal love of **Radha Krishna**. Each Murti is carefully selected for its beauty and spiritual quality.</p>
                <a href="murti.php">View Idols</a>
            </div>
        </div>

        <div class="feature-row">
            <div class="feature-image">
                <img src="img/home3.png" alt="A collection of deity adornments including a small crown and mala">
            </div>
            <div class="feature-content">
                <h3>👑 Shringhar & Adornments</h3>
                <p>Adorn your beloved deities with grace and devotion. Browse our collection of intricate **Malas**, sparkling **Crowns**, and traditional ornaments like the **Bajubandh** and **Vanshi** set. Perfect for enhancing your daily worship.</p>
                <a href="Shringhar.php">Shop Adornments</a>
            </div>
        </div>
    </main>

</body>

</html>