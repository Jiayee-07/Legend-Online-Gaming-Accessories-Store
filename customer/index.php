<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['customer_id']);

$customerName = $_SESSION['customer_name'] ?? '';

$welcomeMessage = $_SESSION['login_success'] ?? '';

unset($_SESSION['login_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LEGEND Gaming | Enter The Next Level</title>

    <link rel="stylesheet" href="css/style.css?v=3">
</head>

<body>
    
<?php require __DIR__ . '/includes/header.php'; ?>

<?php if ($welcomeMessage !== ''): ?>

    <div class="welcome-toast"
         id="welcomeToast"
         role="status">

        <span>✓</span>

        <?php echo htmlspecialchars(
            $welcomeMessage,
            ENT_QUOTES,
            'UTF-8'
        ); ?>

        <button type="button"
                onclick="this.parentElement.remove()"
                aria-label="Close notification">
            ✕
        </button>

    </div>

<?php endif; ?>
   
    <!-- GAMING HERO BANNER -->
    <section class="gaming-banner">

        <img
            src="images/gaming.jpg"
            alt="LEGEND GAMING Banner"
            class="gaming-banner-image"
        >

        <div class="banner-overlay">

            <p class="banner-label">
                <span class="banner-dot"></span>
                WELCOME TO LEGEND GAMING
            </p>

            <h1>
                LEVEL UP<br>
                YOUR <span>GAME.</span>
            </h1>

            <p class="banner-description">
                Discover premium gaming gear.
                Experience gaming without limits.
            </p>

            <a href="products.php" class="banner-shop-btn">
                SHOP NOW <span>→</span>
            </a>

        </div>

    </section>

    <!-- SERVICE BENEFITS -->
    <section class="service-benefits">

        <div class="service-item">
            <div class="service-icon">🚚</div>
            <div>
                <h3>Free Shipping</h3>
                <p>Above RM150</p>
            </div>
        </div>

        <div class="service-item">
            <div class="service-icon">🛡️</div>
            <div>
                <h3>Secure Payment</h3>
                <p>100% Protected</p>
            </div>
        </div>

        <div class="service-item">
            <div class="service-icon">🎧</div>
            <div>
                <h3>24/7 Support</h3>
                <p>Always Here</p>
            </div>
        </div>

    </section>

<!-- What's New Section -->
<section class="whats-new">

    <!-- Section Heading -->
    <div class="whats-new-heading">
        <span class="section-label">DISCOVER MORE</span>
        <h2>WHAT'S NEW</h2>
        <p>Explore our gaming collection and upgrade your gaming experience.</p>
    </div>

    <!-- Four Image Cards -->
    <div class="whats-new-grid">

        <!-- Card 1: Gaming Mouse -->
        <div class="whats-new-card">
            <div class="whats-new-image">
                <img src="images/whats-new-1.jpg" alt="Gaming Mouse">

                <div class="image-overlay">
                    <h3>GAMING MOUSE</h3>
                    <p>Precision in every move.</p>
                </div>
            </div>
        </div>

        <!-- Card 2: Gaming Keyboard -->
        <div class="whats-new-card">
            <div class="whats-new-image">
                <img src="images/whats-new-2.jpg" alt="Gaming Keyboard">

                <div class="image-overlay">
                    <h3>GAMING KEYBOARD</h3>
                    <p>Every keystroke matters.</p>
                </div>
            </div>
        </div>

        <!-- Card 3: Gaming Headset -->
        <div class="whats-new-card">
            <div class="whats-new-image">
                <img src="images/whats-new-3.jpg" alt="Gaming Headset">

                <div class="image-overlay">
                    <h3>GAMING HEADSET</h3>
                    <p>Hear every detail.</p>
                </div>
            </div>
        </div>

        <!-- Card 4: Gaming Setup -->
        <div class="whats-new-card">
            <div class="whats-new-image">
                <img src="images/whats-new-4.jpg" alt="Gaming Setup">

                <div class="image-overlay">
                    <h3>GAMING SETUP</h3>
                    <p>Create your ultimate setup.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- One Shop Now Button -->
    <div class="whats-new-action">
        <a href="products.php" class="whats-new-btn">
            SHOP NOW <span>→</span>
        </a>
    </div>

</section>

    <!-- Footer -->
    <footer class="footer">

        <h2>LEGEND GAMING</h2>

        <p>Technology meets simplicity.</p>

        <p>© 2026 LEGEND Gaming. All Rights Reserved.</p>

    </footer>


    <script src="js/main.js?v=3"></script>

</body>
</html>
