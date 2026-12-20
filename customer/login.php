<?php
session_start();

require_once __DIR__ . '/../config/database.php';

// Already logged in
if (isset($_SESSION['customer_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$email = "";

$registerSuccess =
    $_SESSION['register_success'] ?? '';

unset($_SESSION['register_success']);

// Generate CSRF token
if (empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

// Handle login submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $csrf = (string) ($_POST['csrf_token'] ?? '');

    // CSRF validation
    if (!hash_equals($_SESSION['login_csrf'], $csrf)) {

        $error = "Invalid request. Please try again.";

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {

        $error = "Please enter a valid email address.";

    } elseif (
        $password === "" ||
        strlen($password) > 72
    ) {

        $error = "Please enter a valid password.";

    } else {

        try {

            // Find customer by email
            $sql = "SELECT
                        customer_id,
                        full_name,
                        email,
                        password_hash,
                        status
                    FROM customers
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'email' => $email
            ]);

            $customer = $stmt->fetch();

            // Verify customer account
            if (
                $customer &&
                password_verify(
                    $password,
                    $customer['password_hash']
                ) &&
                $customer['status'] === 'active'
            ) {

                // Update last login
                $update = $pdo->prepare(
                    "UPDATE customers
                     SET last_login = NOW()
                     WHERE customer_id = :customer_id"
                );

                $update->execute([
                    'customer_id' => $customer['customer_id']
                ]);

                // Prevent session fixation
                session_regenerate_id(true);

                // Save customer session
                $_SESSION['customer_id'] =
                    $customer['customer_id'];

                $_SESSION['customer_name'] =
                    $customer['full_name'];

                $_SESSION['customer_email'] =
                    $customer['email'];

                $_SESSION['customer_logged_in'] = true;

                $_SESSION['login_success'] =
                    "Welcome back, " .
                    $customer['full_name'] . "!";

                $_SESSION['logout_csrf'] =
                    bin2hex(random_bytes(32));

                unset($_SESSION['login_csrf']);

                // Redirect to Home Page
                header("Location: index.php");
                exit;

            } else {

                $error =
                    "Invalid email or password. " .
                    "Please try again. If you don't have " .
                    "an account, please register below.";

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $error =
                "Unable to log in at the moment. " .
                "Please try again later.";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | LEGEND GAMING</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">

</head>

<body class="auth-page">

    <!-- =========================================
         NAVIGATION BAR
    ========================================== -->

    <header class="navbar">

        <div class="logo">

            <span class="logo-legend">LEGEND</span>
            <span class="logo-gaming">GAMING</span>

        </div>

        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Open navigation menu"
                aria-expanded="false">

            ☰

        </button>

        <nav class="nav-links" id="navLinks">

            <a href="index.php">Home</a>

            <a href="about.php">About Us</a>

            <a href="products.php">Products</a>

            <a href="login.php" class="active">
                Login
            </a>

        </nav>

        <a href="cart.php" class="cart-btn">
            🛒 Cart
        </a>

    </header>


    <!-- =========================================
         LOGIN SECTION
    ========================================== -->

    <main class="auth-section">

        <div class="auth-container login-container">


            <!-- =================================
                 LEFT SIDE: GAMING BANNER
            ================================== -->

            <section class="auth-banner">

                <div class="auth-banner-content">

                    <span class="auth-badge">
                        PLAYER ACCESS
                    </span>

                    <h1>
                        WELCOME<br>
                        BACK, <span>LEGEND.</span>
                    </h1>

                    <p>
                        Gear up. Log in. Level up.
                        Your ultimate gaming experience
                        starts here.
                    </p>


                    <!-- CUSTOMER BENEFITS -->

                    <div class="auth-benefits">

                        <div class="auth-benefit">

                            <span>✓</span>

                            Access your personal account

                        </div>

                        <div class="auth-benefit">

                            <span>✓</span>

                            Discover premium gaming gear

                        </div>

                        <div class="auth-benefit">

                            <span>✓</span>

                            Track your orders anytime

                        </div>

                        <div class="auth-benefit">

                            <span>✓</span>

                            Enjoy a seamless shopping experience

                        </div>

                    </div>


                    <div class="auth-banner-bottom">

                        TECHNOLOGY MEETS SIMPLICITY.

                    </div>

                </div>

            </section>


            <!-- =================================
                 RIGHT SIDE: LOGIN FORM
            ================================== -->

            <section class="auth-form-panel">

                <div class="auth-form-heading">

                    <p class="auth-label">
                        CUSTOMER LOGIN
                    </p>

                    <h2>
                        SIGN <span>IN</span>
                    </h2>

                    <p>
                        Welcome back! Please enter your details.
                    </p>

                </div>


                <!-- FORM MESSAGE -->
                
                <div id="formMessage"
                    class="auth-message <?php
                        echo $error !== '' ? 'error' : '';
                    ?>"
                    role="status"
                    aria-live="polite"
                    <?php
                        echo (
                            $error === '' &&
                            $registerSuccess === ''
                        ) ? 'hidden' : '';
                    ?>>

                    <?php

                        if ($error !== '') {

                            echo htmlspecialchars(
                                $error,
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        } else {

                            echo htmlspecialchars(
                                $registerSuccess,
                                ENT_QUOTES,
                                'UTF-8'
                            );

                        }

                    ?>

                </div>

                <!-- LOGIN FORM -->

                <form id="loginForm"
                      method="POST"
                      action="login.php"
                      novalidate>
                <input type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars(
                        $_SESSION['login_csrf'],
                        ENT_QUOTES,
                        'UTF-8'
                ); ?>">

                    <!-- EMAIL ADDRESS -->

                    <div class="auth-field">

                        <label for="email">

                            Email Address <span>*</span>

                        </label>

                        <input type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email address"
                            autocomplete="email"
                            maxlength="150"
                            aria-describedby="emailError"
                            value="<?php echo htmlspecialchars(
                                $email,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>"
                            required>
                    </div>


                    <!-- PASSWORD -->

                    <div class="auth-field">

                        <label for="password">

                            Password <span>*</span>

                        </label>

                        <div class="password-wrapper">

                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Enter your password"
                                   autocomplete="current-password"
                                   maxlength="64"
                                   aria-describedby="passwordError"
                                   required>

                            <button type="button"
                                    class="password-toggle"
                                    data-target="password"
                                    aria-label="Show password"
                                    aria-pressed="false">

                                Show

                            </button>

                        </div>

                        <small class="field-error"
                               id="passwordError"
                               aria-live="polite">
                        </small>

                    </div>


                    <!-- LOGIN BUTTON -->

                    <button type="submit"
                            class="auth-submit"
                            id="loginButton"
                            disabled>

                        LOGIN

                        <span>→</span>

                    </button>

                    <noscript>

                        <p class="field-error">

                            Please enable JavaScript
                            to continue.

                        </p>

                    </noscript>

                </form>


                <!-- =================================
                     DIVIDER
                ================================== -->

                <div class="auth-divider">

                    <span></span>

                    <p>OR</p>

                    <span></span>

                </div>


                <!-- =================================
                     REGISTER ACCOUNT
                ================================== -->

                <div class="register-section">

                    <p>
                        Don't have an account yet?
                    </p>

                    <a href="register.php"
                       class="auth-register-btn">

                        CREATE AN ACCOUNT

                    </a>

                </div>


                <!-- BACK TO HOME -->

                <a href="index.php"
                   class="auth-back">

                    ← Back to Home

                </a>

            </section>

        </div>

    </main>


    <!-- =========================================
         FOOTER
    ========================================== -->

    <footer class="auth-footer">

        <p>
            © <?php echo date("Y"); ?>
            LEGEND GAMING. All Rights Reserved.
        </p>

        <p>
            Technology meets simplicity.
        </p>

    </footer>


    <!-- JAVASCRIPT -->

    <script src="js/main.js"></script>
    <script src="js/auth.js"></script>

</body>

</html>
