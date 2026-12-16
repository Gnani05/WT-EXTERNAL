
<?php
session_start();
require_once "config/db.php";

$stmt = $conn->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = [
    "All", "Fruits", "Vegetables", "Dairy",
    "Grains", "Essentials", "Snacks", "Beverages"
];

$categoryImages = [
    "Fruits" => "https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=400",
    "Vegetables" => "https://images.unsplash.com/photo-1540420773420-3366772f4999?w=400",
    "Dairy" => "https://images.unsplash.com/photo-1550583724-b2692b85b150?w=400",
    "Grains" => "https://images.unsplash.com/photo-1586201375761-83865001e31c?w=400",
    "Essentials" => "https://images.unsplash.com/photo-1583258292688-d0213dc5a3a8?w=400",
    "Snacks" => "https://images.unsplash.com/photo-1621939514649-280e2aa9f8f2?w=400",
    "Beverages" => "https://images.unsplash.com/photo-1544145945-f90425340c7e?w=400"
];

$categoryColors = [
    "Fruits" => "#fff0df",
    "Vegetables" => "#e7f6e9",
    "Dairy" => "#eaf3ff",
    "Grains" => "#fff4d9",
    "Essentials" => "#fce9ef",
    "Snacks" => "#f5ebff",
    "Beverages" => "#e4f8f7"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshMart - Online Grocery Store</title>

    <link rel="stylesheet" href="assets/style.css?v=3">
</head>

<body>

<!-- HEADER -->

<header class="top-header">

    <div class="logo">
        <span>Fresh</span>Mart
        <small>GROCERIES & MORE</small>
    </div>

    <div class="delivery">
        <span>Deliver to</span>
        <strong>Your Location</strong>
    </div>

    <div class="search-box">
        <span>🔍</span>
        <input type="text" id="search"
               placeholder="Search for fruits, vegetables, groceries...">
    </div>

    <div class="account">
        <?php if (isset($_SESSION["user_id"])): ?>
            <span>Hi, <?php echo htmlspecialchars($_SESSION["name"]); ?></span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="register-btn">Sign Up</a>
        <?php endif; ?>
    </div>

</header>

<!-- NAVIGATION -->

<nav class="category-nav">

    <?php foreach ($categories as $category): ?>
        <button type="button"
                class="category-link"
                onclick="filterCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
            <?php echo htmlspecialchars($category); ?>
        </button>
    <?php endforeach; ?>

</nav>

<!-- MAIN CONTENT -->

<main>

    <!-- HERO BANNER -->

    <section class="hero">

        <div class="hero-content">
            <p class="offer-tag">FRESHNESS AT YOUR DOORSTEP</p>

            <h1>Groceries Made<br>Fresh & Easy!</h1>

            <p>
                Everything you need for your home,
                delivered with freshness.
            </p>

            <a href="#products" class="shop-btn">
                Explore Products →
            </a>
        </div>

        <div class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=900"
                alt="Fresh grocery products">
        </div>

    </section>

    <!-- CATEGORY SECTION -->

    <section class="container">

        <div class="section-heading">
            <div>
                <h2>Shop by Category</h2>
                <p>Everything you need in one place</p>
            </div>
        </div>

        <div class="category-grid">

            <?php foreach ($categoryImages as $name => $image): ?>

                <div class="category-card"
                     style="background: <?php echo $categoryColors[$name]; ?>"
                     onclick="filterCategory(<?php echo htmlspecialchars(json_encode($name)); ?>)">

                    <img src="<?php echo htmlspecialchars($image); ?>"
                         alt="<?php echo htmlspecialchars($name); ?>">

                    <h3><?php echo htmlspecialchars($name); ?></h3>
                    <span>Explore →</span>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- PRODUCTS SECTION -->

    <section class="container" id="products">

        <div class="section-heading">
            <div>
                <h2>Popular Grocery Products</h2>
                <p>Fresh products at affordable prices</p>
            </div>

            <span class="product-count">
                <?php echo count($products); ?> Products
            </span>
        </div>

        <div class="filter-buttons">

            <?php foreach ($categories as $category): ?>

                <button type="button"
                        onclick="filterCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
                    <?php echo htmlspecialchars($category); ?>
                </button>

            <?php endforeach; ?>

        </div>

        <div class="product-grid" id="productGrid">

            <?php foreach ($products as $product): ?>

                <?php
                $category = $product["category"];
                $image = $categoryImages[$category] ?? $categoryImages["Essentials"];
                $color = $categoryColors[$category] ?? "#f5f5f5";
                ?>

                <div class="product-card"
                     data-name="<?php echo htmlspecialchars(strtolower($product["name"])); ?>"
                     data-category="<?php echo htmlspecialchars($category); ?>">

                    <div class="product-image"
                         style="background: <?php echo $color; ?>">

                        <img src="<?php echo htmlspecialchars($image); ?>"
                             alt="<?php echo htmlspecialchars($product["name"]); ?>">

                        <span class="category-badge">
                            <?php echo htmlspecialchars($category); ?>
                        </span>

                    </div>

                    <div class="product-info">

                        <h3><?php echo htmlspecialchars($product["name"]); ?></h3>

                        <p class="description">
                            <?php echo htmlspecialchars($product["description"] ?? ""); ?>
                        </p>

                        <div class="product-bottom">

                            <div>
                                <strong class="price">
                                    ₹<?php echo number_format((float)$product["price"], 2); ?>
                                </strong>

                                <p class="stock">
                                    <?php if ($product["quantity"] > 0): ?>
                                        <span class="available">In Stock</span>
                                    <?php else: ?>
                                        <span class="unavailable">Out of Stock</span>
                                    <?php endif; ?>
                                </p>
                            </div>

                            <?php if ($product["quantity"] > 0): ?>
                                <span class="stock-quantity">
                                    <?php echo (int)$product["quantity"]; ?> available
                                </span>
                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <p id="noProducts" class="no-products" style="display:none;">
            No products found!
        </p>

    </section>

    <!-- PROMOTION -->

    <section class="promo container">

        <div>
            <p>FRESH DEALS EVERY DAY</p>
            <h2>Make Your Grocery Shopping Easy!</h2>
            <span>Quality products. Better prices. Happy homes.</span>
        </div>

        <div class="promo-icon">🛒</div>

    </section>

</main>

<!-- FOOTER -->

<footer class="footer">

    <div class="footer-content">

        <div>
            <h2>FreshMart</h2>
            <p>Your everyday grocery shopping partner.</p>
        </div>

        <div>
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
        </div>

        <div>
            <h3>Categories</h3>
            <p>Fruits & Vegetables</p>
            <p>Dairy Products</p>
            <p>Snacks & Beverages</p>
        </div>

    </div>

    <p class="copyright">
        © 2026 FreshMart. All Rights Reserved.
    </p>

</footer>

<script src="assets/script.js?v=3"></script>

</body>
</html>
