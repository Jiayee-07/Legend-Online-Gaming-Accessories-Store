<?php

// ============================================
// LEGEND GAMING
// CUSTOMER REGISTRATION SYSTEM
// ============================================

session_start();

require_once __DIR__ . '/../config/database.php';


// ============================================
// 1. CHECK LOGIN STATUS
// ============================================

if (isset($_SESSION['customer_id'])) {

    header("Location: index.php");
    exit;

}


// ============================================
// 2. INITIALIZE VARIABLES
// ============================================

$error = "";

$fullName = "";
$email = "";
$phone = "";

$termsAccepted = false;


// ============================================
// 3. GENERATE CSRF TOKEN
// ============================================

if (empty($_SESSION['register_csrf'])) {

    $_SESSION['register_csrf'] =
        bin2hex(random_bytes(32));

}


// ============================================
// 4. HANDLE REGISTRATION
// ============================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Safely retrieve submitted values

    function postString($key) {

        $value = $_POST[$key] ?? '';

        return is_string($value) ? $value : '';

    }

    $fullName = trim(postString('full_name'));

    $email = strtolower(
        trim(postString('email'))
    );

    $phone = trim(postString('phone'));

    $password = postString('password');

    $confirmPassword =
        postString('confirm_password');

    $csrfToken = postString('csrf_token');

    $termsAccepted =
        postString('terms') === '1';


    // ========================================
    // 5. SERVER-SIDE VALIDATION
    // ========================================

    if (
        !hash_equals(
            $_SESSION['register_csrf'],
            $csrfToken
        )
    ) {

        $error =
            "Invalid request. Please try again.";

    } elseif (
        mb_strlen($fullName, 'UTF-8') < 2 ||
        mb_strlen($fullName, 'UTF-8') > 100 ||
        !preg_match('/\p{L}/u', $fullName)
    ) {

        $error =
            "Please enter a valid full name.";

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {

        $error =
            "Please enter a valid email address.";

    } elseif (
        $phone !== '' &&
        (
            strlen($phone) > 20 ||
            !preg_match(
                '/^\+?[0-9]{7,15}$/',
                preg_replace('/[\s()-]/', '', $phone)
            )
        )
    ) {

        $error =
            "Please enter a valid phone number.";

    } elseif (
        mb_strlen($password, 'UTF-8') < 8
    ) {

        $error =
            "Password must contain at least 8 characters.";

    } elseif (
        mb_strlen($password, 'UTF-8') > 64 ||
        strlen($password) > 72 ||
        strpos($password, "\0") !== false
    ) {

        $error =
            "Please enter a valid password within the allowed length.";

    } elseif (
        trim($password) === ''
    ) {

        $error =
            "Password cannot contain only spaces.";

    } elseif (
        $password !== $confirmPassword
    ) {

        $error =
            "Passwords do not match.";

    } elseif (!$termsAccepted) {

        $error =
            "Please agree to the Terms & Conditions.";

    } else {

        try {

            // =================================
            // 6. CHECK DUPLICATE EMAIL
            // =================================

            $checkEmail = $pdo->prepare(
                "SELECT customer_id
                 FROM customers
                 WHERE email = :email
                 LIMIT 1"
            );

            $checkEmail->execute([
                'email' => $email
            ]);

            if ($checkEmail->fetch()) {

                $error =
                    "Unable to register with this email. " .
                    "Please use another email or try logging in.";

            } else {

                // =============================
                // 7. HASH PASSWORD
                // =============================

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


                // =============================
                // 8. INSERT CUSTOMER
                // =============================

                $sql = "INSERT INTO customers
                        (
                            full_name,
                            email,
                            password_hash,
                            phone,
                            status
                        )
                        VALUES
                        (
                            :full_name,
                            :email,
                            :password_hash,
                            :phone,
                            'active'
                        )";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([

                    'full_name' => $fullName,

                    'email' => $email,

                    'password_hash' => $passwordHash,

                    'phone' => $phone !== ''
                        ? $phone
                        : null

                ]);


                // =============================
                // 9. REGISTRATION SUCCESS
                // =============================

                $_SESSION['register_success'] =
                    "Account created successfully! " .
                    "Please log in to continue.";

                unset($_SESSION['register_csrf']);


                // Redirect to Login Page

                header("Location: login.php", true, 303);
                exit;

            }

        } catch (PDOException $e) {

            // Handle duplicate email safely

            if (
                isset($e->errorInfo[1]) &&
                (int) $e->errorInfo[1] === 1062
            ) {

                $error =
                    "Unable to register with this email. " .
                    "Please use another email or try logging in.";

            } else {

                error_log($e->getMessage());

                $error =
                    "Registration is currently unavailable. " .
                    "Please try again later.";

            }

        }

    }

}

// ============================================
// 10. HTML ESCAPE FUNCTION
// ============================================

function escape($value) {

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register | LEGEND GAMING</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="css/auth.css">

</head>

<body class="auth-page">


    <!-- =====================================
         NAVIGATION BAR
    ====================================== -->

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

            <a href="login.php">Login</a>

        </nav>

        <a href="cart.php" class="cart-btn">

            🛒 Cart

        </a>

    </header>


    <!-- =====================================
         REGISTER SECTION
    ====================================== -->

    <main class="auth-section">

       <div class="auth-container register-container">

            <!-- LEFT SIDE: GAMING BANNER -->

            <section class="auth-banner">

                <div class="auth-banner-content">

                    <span class="auth-badge">

                        JOIN THE LEGEND

                    </span>

                    <h1>

                        BECOME A<br>

                        <span>LEGEND.</span>

                    </h1>

                    <p>

                        Your ultimate gaming journey starts here.
                        Create your account and discover
                        a better gaming experience.

                    </p>


                    <div class="auth-benefits">

                        <div class="auth-benefit">

                            <span>✓</span>

                            Discover premium gaming gear

                        </div>

                        <div class="auth-benefit">

                            <span>✓</span>

                            Manage your personal account

                        </div>

                        <div class="auth-benefit">

                            <span>✓</span>

                            Track your orders anytime

                        </div>

                        <div class="auth-benefit">

                            <span>✓</span>

                            Join the LEGEND community

                        </div>

                    </div>


                    <div class="auth-banner-bottom">

                        TECHNOLOGY MEETS SIMPLICITY.

                    </div>

                </div>

            </section>


            <!-- RIGHT SIDE: REGISTER FORM -->

            <section class="auth-form-panel">

                <div class="auth-form-heading">

                    <p class="auth-label">

                        CUSTOMER REGISTRATION

                    </p>

                    <h2>

                        CREATE <span>ACCOUNT</span>

                    </h2>

                    <p>

                        Start your gaming journey today.

                    </p>

                </div>


                <!-- ERROR MESSAGE -->

                <div id="formMessage"
                     class="auth-message <?php
                         echo $error !== '' ? 'error' : '';
                     ?>"
                     role="status"
                     aria-live="polite"
                     <?php
                         echo $error === '' ? 'hidden' : '';
                     ?>>

                    <?php echo escape($error); ?>

                </div>


                <!-- REGISTER FORM -->

                <form id="registerForm"
                      method="POST"
                      action="register.php"
                      novalidate>


                    <!-- CSRF TOKEN -->

                    <input type="hidden"
                           name="csrf_token"
                           value="<?php
                               echo escape(
                                   $_SESSION['register_csrf']
                               );
                           ?>">


                    <!-- FULL NAME -->

                    <div class="auth-field">

                        <label for="fullName">

                            Full Name <span>*</span>

                        </label>

                        <input type="text"
                               id="fullName"
                               name="full_name"
                               placeholder="Enter your full name"
                               autocomplete="name"
                               maxlength="100"
                               value="<?php
                                   echo escape($fullName);
                               ?>"
                               aria-describedby="fullNameError"
                               required>

                        <small class="field-error"
                               id="fullNameError"
                               aria-live="polite">
                        </small>

                    </div>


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
                               value="<?php
                                   echo escape($email);
                               ?>"
                               aria-describedby="emailError"
                               required>

                        <small class="field-error"
                               id="emailError"
                               aria-live="polite">
                        </small>

                    </div>


                    <!-- PHONE NUMBER -->

                    <div class="auth-field">

                        <label for="phone">

                            Phone Number

                            <small>(Optional)</small>

                        </label>

                        <input type="tel"
                               id="phone"
                               name="phone"
                               placeholder="e.g. 0123456789"
                               autocomplete="tel"
                               maxlength="20"
                               value="<?php
                                   echo escape($phone);
                               ?>"
                               aria-describedby="phoneError">

                        <small class="field-error"
                               id="phoneError"
                               aria-live="polite">
                        </small>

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
                                   placeholder="Create your password"
                                   autocomplete="new-password"
                                   minlength="8"
                                   maxlength="64"
                                   aria-describedby="strengthText passwordError"
                                   required>

                            <button type="button"
                                    class="password-toggle"
                                    data-target="password"
                                    aria-label="Show password"
                                    aria-pressed="false">

                                Show

                            </button>

                        </div>


                        <!-- PASSWORD STRENGTH -->

                        <div class="password-strength">

                            <div class="strength-track">

                                <div id="strengthBar"
                                     class="strength-bar">
                                </div>

                            </div>

                            <small id="strengthText">

                                Use at least 8 characters.

                            </small>

                        </div>

                        <small class="field-error"
                               id="passwordError"
                               aria-live="polite">
                        </small>

                    </div>


                    <!-- CONFIRM PASSWORD -->

                    <div class="auth-field">

                        <label for="confirmPassword">

                            Confirm Password <span>*</span>

                        </label>

                        <div class="password-wrapper">

                            <input type="password"
                                   id="confirmPassword"
                                   name="confirm_password"
                                   placeholder="Confirm your password"
                                   autocomplete="new-password"
                                   maxlength="64"
                                   aria-describedby="confirmPasswordError"
                                   required>

                            <button type="button"
                                    class="password-toggle"
                                    data-target="confirmPassword"
                                    aria-label="Show confirm password"
                                    aria-pressed="false">

                                Show

                            </button>

                        </div>

                        <small class="field-error"
                               id="confirmPasswordError"
                               aria-live="polite">
                        </small>

                    </div>


                    <!-- TERMS & CONDITIONS -->

                    <div class="auth-terms">

                        <div class="terms-label">

                            <input type="checkbox"
                                   id="terms"
                                   name="terms"
                                   value="1"
                                   aria-describedby="termsError"
                                   <?php
                                       echo $termsAccepted
                                           ? 'checked'
                                           : '';
                                   ?>
                                   required>

                            <span>

                                <label for="terms">
                                    I agree to the
                                </label>

                                <button type="button"
                                        class="terms-link"
                                        id="openTerms">

                                    Terms &amp; Conditions

                                </button>.

                            </span>

                        </div>

                        <small class="field-error"
                               id="termsError"
                               aria-live="polite">
                        </small>

                    </div>


                    <!-- CREATE ACCOUNT BUTTON -->

                    <button type="submit"
                            class="auth-submit"
                            id="registerButton">

                        CREATE ACCOUNT

                        <span>→</span>

                    </button>

                </form>


                <!-- DIVIDER -->

                <div class="auth-divider">

                    <span></span>

                    <p>OR</p>

                    <span></span>

                </div>


                <!-- LOGIN BUTTON -->

                <div class="register-section">

                    <p>

                        Already have an account?

                    </p>

                    <a href="login.php"
                       class="auth-register-btn">

                        LOGIN HERE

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


    <!-- =====================================
         TERMS & CONDITIONS DIALOG
    ====================================== -->

    <dialog id="termsDialog"
            class="terms-dialog">

        <div class="terms-dialog-heading">

            <h2>Terms &amp; Conditions</h2>

            <button type="button"
                    id="closeTerms"
                    class="terms-close"
                    aria-label="Close terms">

                ✕

            </button>

        </div>

        <p>

            LEGEND GAMING is a university
            demonstration project.

        </p>

        <ul>

            <li>

                Please provide accurate
                account information.

            </li>

            <li>

                Keep your account password
                confidential.

            </li>

            <li>

                Do not misuse the website
                or its services.

            </li>

            <li>

                Purchases and payments are
                simulated for educational purposes.

            </li>

        </ul>

        <button type="button"
                class="auth-submit"
                id="acceptTerms">

            I AGREE

        </button>

    </dialog>


    <!-- =====================================
         FOOTER
    ====================================== -->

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
