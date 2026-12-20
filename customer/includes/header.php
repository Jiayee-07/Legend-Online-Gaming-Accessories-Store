
<?php

// ============================================
// LEGEND GAMING - SHARED CUSTOMER HEADER
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Customer Login Status
$isLoggedIn = isset($_SESSION['customer_id']);

$customerName = $_SESSION['customer_name'] ?? '';

// Current Page
$currentPage = basename($_SERVER['SCRIPT_NAME']);

// Logout Security Token
if ($isLoggedIn && empty($_SESSION['logout_csrf'])) {
    $_SESSION['logout_csrf'] = bin2hex(random_bytes(32));
}

?>

<header class="navbar">

    <!-- LOGO -->

    <div class="logo">
        <span class="logo-legend">LEGEND</span>
        <span class="logo-gaming">GAMING</span>
    </div>


    <!-- MOBILE NAVIGATION -->

    <button type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Open navigation menu"
            aria-expanded="false">

        ☰

    </button>


    <!-- NAVIGATION LINKS -->

    <nav class="nav-links" id="navLinks">

        <a href="index.php"
           class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
            Home
        </a>

        <a href="about.php"
           class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">
            About Us
        </a>

        <a href="products.php"
           class="<?= $currentPage === 'products.php' ? 'active' : '' ?>">
            Products
        </a>


        <?php if ($isLoggedIn): ?>

            <!-- CUSTOMER ACCOUNT -->

            <div class="account-dropdown">

                <button type="button"
                        class="account-btn"
                        id="accountButton"
                        aria-expanded="false"
                        aria-controls="accountMenu">

                    <!-- USER ICON -->

                    <span class="account-avatar">

                        <svg width="19"
                             height="19"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">

                            <circle cx="12" cy="8" r="4"/>

                            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                        </svg>

                    </span>


                    <!-- CUSTOMER NAME -->

                    <span class="account-name">

                        <?= htmlspecialchars(
                            $customerName,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>


                    <!-- DROPDOWN ARROW -->

                    <svg class="account-arrow"
                         width="14"
                         height="14"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.5"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="m6 9 6 6 6-6"/>

                    </svg>

                </button>


                <!-- ACCOUNT DROPDOWN MENU -->

                <div class="account-menu"
                     id="accountMenu"
                     hidden>

                    <div class="account-menu-header">

                        <small>WELCOME BACK</small>

                        <strong>

                            <?= htmlspecialchars(
                                $customerName,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </strong>

                    </div>


                    <a href="dashboard.php">
                        My Dashboard
                    </a>

                    <a href="dashboard.php#profile">
                        My Profile
                    </a>

                    <a href="dashboard.php#orders">
                        My Orders
                    </a>


                    <div class="account-divider"></div>


                    <!-- LOGOUT -->

                    <form method="POST" action="logout.php">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= htmlspecialchars(
                                   $_SESSION['logout_csrf'] ?? '',
                                   ENT_QUOTES,
                                   'UTF-8'
                               ) ?>">

                        <button type="submit"
                                class="logout-link">

                            Logout

                        </button>

                    </form>

                </div>

            </div>


        <?php else: ?>

            <!-- GUEST LOGIN -->

            <a href="login.php"
               class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">

                Login

            </a>

        <?php endif; ?>

    </nav>


    <!-- SHOPPING CART -->

    <a href="cart.php" class="cart-btn">
        🛒 Cart
    </a>

</header>
