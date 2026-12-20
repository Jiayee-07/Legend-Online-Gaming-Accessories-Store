
// ============================================
// LEGEND GAMING
// CUSTOMER AUTHENTICATION JAVASCRIPT
// ============================================

document.addEventListener("DOMContentLoaded", function () {


    // ========================================
    // 1. SHOW / HIDE PASSWORD
    // ========================================

    const passwordToggles =
        document.querySelectorAll(".password-toggle");

    passwordToggles.forEach(function (button) {

        button.addEventListener("click", function () {

            const targetInput =
                document.getElementById(button.dataset.target);

            if (!targetInput) {
                return;
            }

            const isHidden =
                targetInput.type === "password";

            targetInput.type =
                isHidden ? "text" : "password";

            button.textContent =
                isHidden ? "Hide" : "Show";

            button.setAttribute(
                "aria-pressed",
                String(isHidden)
            );

            button.setAttribute(
                "aria-label",
                isHidden ? "Hide password" : "Show password"
            );

        });

    });


    // ========================================
    // 2. SHARED VALIDATION FUNCTIONS
    // ========================================

    function showError(input, message) {

        const errorElement =
            document.getElementById(input.id + "Error");

        input.classList.remove("input-valid");
        input.classList.add("input-error");

        input.setAttribute("aria-invalid", "true");

        if (errorElement) {

            errorElement.textContent = message;

        }

        return false;

    }


    function showValid(input) {

        const errorElement =
            document.getElementById(input.id + "Error");

        input.classList.remove("input-error");
        input.classList.add("input-valid");

        input.removeAttribute("aria-invalid");

        if (errorElement) {

            errorElement.textContent = "";

        }

        return true;

    }


    function clearValidation(input) {

        const errorElement =
            document.getElementById(input.id + "Error");

        input.classList.remove(
            "input-error",
            "input-valid"
        );

        input.removeAttribute("aria-invalid");

        if (errorElement) {

            errorElement.textContent = "";

        }

    }


    function showFormMessage(message, isError = false) {

        const formMessage =
            document.getElementById("formMessage");

        if (!formMessage) {
            return;
        }

        formMessage.textContent = message;

        formMessage.classList.toggle(
            "error",
            isError
        );

        formMessage.hidden = false;

    }


    function hideFormMessage() {

        const formMessage =
            document.getElementById("formMessage");

        if (formMessage) {

            formMessage.hidden = true;

        }

    }


    function focusFirstInvalid(form) {

        const firstInvalid =
            form.querySelector('[aria-invalid="true"]');

        if (firstInvalid) {

            firstInvalid.focus();

        }

    }


    // ========================================
    // 3. EMAIL VALIDATION
    // ========================================

    function validateEmail(input) {

        const value = input.value.trim();

        const emailPattern =
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (value === "") {

            return showError(
                input,
                "Please enter your email address."
            );

        }

        if (
            value.length > 150 ||
            !emailPattern.test(value)
        ) {

            return showError(
                input,
                "Please enter a valid email address."
            );

        }

        return showValid(input);

    }


    // ========================================
    // 4. CUSTOMER LOGIN FORM
    // ========================================

    const loginForm =
        document.getElementById("loginForm");

    if (loginForm) {

        const email =
            document.getElementById("email");

        const password =
            document.getElementById("password");

        const loginButton =
            document.getElementById("loginButton");


        // ====================================
        // LOGIN PASSWORD VALIDATION
        // ====================================

        function validateLoginPassword() {

            if (password.value === "") {

                return showError(
                    password,
                    "Please enter your password."
                );

            }

            if (
                password.value.length > 64 ||
                new TextEncoder().encode(password.value).length > 72
            ) {

                return showError(
                    password,
                    "Password is too long."
                );

            }

            return showValid(password);

        }


        // ====================================
        // REAL-TIME VALIDATION
        // ====================================

        email.addEventListener("blur", function () {

            validateEmail(email);

        });


        email.addEventListener("input", function () {

            hideFormMessage();

            if (email.classList.contains("input-error")) {

                validateEmail(email);

            }

        });


        password.addEventListener("blur", function () {

            validateLoginPassword();

        });


        password.addEventListener("input", function () {

            hideFormMessage();

            if (password.classList.contains("input-error")) {

                validateLoginPassword();

            }

        });


        // ====================================
        // LOGIN FORM SUBMISSION
        // ====================================

        
        loginForm.addEventListener("submit", function (event) {

            hideFormMessage();

            const isEmailValid =
                validateEmail(email);

            const isPasswordValid =
                validateLoginPassword();

            // Stop submission only if validation fails
            if (!isEmailValid || !isPasswordValid) {

                event.preventDefault();

                showFormMessage(
                    "Please correct the highlighted fields.",
                    true
                );

                focusFirstInvalid(loginForm);

                return;

            }

            // Valid form:
            // Allow submission to PHP backend

            loginButton.disabled = true;

            loginButton.textContent = "LOGGING IN...";

        });

        loginButton.disabled = false;
}

    // ========================================
    // 5. CUSTOMER REGISTER FORM
    // Shared with register.php
    // ========================================

    const registerForm =
        document.getElementById("registerForm");

    if (registerForm) {

        const fullName =
            document.getElementById("fullName");

        const email =
            document.getElementById("email");

        const phone =
            document.getElementById("phone");

        const password =
            document.getElementById("password");

        const confirmPassword =
            document.getElementById("confirmPassword");

        const terms =
            document.getElementById("terms");

        const registerButton =
            document.getElementById("registerButton");

        const strengthBar =
            document.getElementById("strengthBar");

        const strengthText =
            document.getElementById("strengthText");


        // ====================================
        // FULL NAME VALIDATION
        // ====================================

        function validateFullName() {

            const value = fullName.value.trim();

            if (value === "") {

                return showError(
                    fullName,
                    "Please enter your full name."
                );

            }

            if (
                value.length < 2 ||
                value.length > 100 ||
                !/\p{L}/u.test(value)
            ) {

                return showError(
                    fullName,
                    "Please enter a valid full name."
                );

            }

            return showValid(fullName);

        }


        // ====================================
        // PHONE NUMBER VALIDATION
        // ====================================

        function validatePhone() {

            const value = phone.value.trim();

            if (value === "") {

                clearValidation(phone);

                return true;

            }

            const normalizedPhone =
                value.replace(/[\s()-]/g, "");

            if (!/^\+?[0-9]{7,15}$/.test(normalizedPhone)) {

                return showError(
                    phone,
                    "Please enter a valid phone number."
                );

            }

            return showValid(phone);

        }


        // ====================================
        // REGISTER PASSWORD VALIDATION
        // ====================================

        function validateRegisterPassword() {

            const value = password.value;

            if (value === "") {

                return showError(
                    password,
                    "Please create a password."
                );

            }

            if (value.length < 8) {

                return showError(
                    password,
                    "Password must contain at least 8 characters."
                );

            }

            if (
                value.length > 64 ||
                new TextEncoder().encode(value).length > 72
            ) {

                return showError(
                    password,
                    "Password is too long."
                );

            }

            if (value.trim() === "") {

                return showError(
                    password,
                    "Password cannot contain only spaces."
                );

            }

            return showValid(password);

        }


        // ====================================
        // CONFIRM PASSWORD VALIDATION
        // ====================================

        function validateConfirmPassword() {

            if (confirmPassword.value === "") {

                return showError(
                    confirmPassword,
                    "Please confirm your password."
                );

            }

            if (
                confirmPassword.value !== password.value
            ) {

                return showError(
                    confirmPassword,
                    "Passwords do not match."
                );

            }

            return showValid(confirmPassword);

        }


        // ====================================
        // PASSWORD STRENGTH
        // ====================================

        function updatePasswordStrength() {

            if (!strengthBar || !strengthText) {
                return;
            }

            const value = password.value;

            let score = 0;

            strengthBar.className = "strength-bar";

            if (value === "") {

                strengthText.textContent =
                    "Use at least 8 characters.";

                strengthText.style.color = "";

                return;

            }

            if (value.length >= 8) score++;

            if (value.length >= 12) score++;

            if (/[a-z]/.test(value)) score++;

            if (/[A-Z]/.test(value)) score++;

            if (/[0-9]/.test(value)) score++;

            if (/[^A-Za-z0-9\s]/.test(value)) score++;


            if (value.length < 8 || score <= 2) {

                strengthBar.classList.add("weak");

                strengthText.textContent =
                    "Weak password";

                strengthText.style.color =
                    "#ff647c";

            } else if (score <= 4) {

                strengthBar.classList.add("medium");

                strengthText.textContent =
                    "Medium password";

                strengthText.style.color =
                    "#ffb84d";

            } else {

                strengthBar.classList.add("strong");

                strengthText.textContent =
                    "Strong password";

                strengthText.style.color =
                    "#39f58a";

            }

        }


        // ====================================
        // TERMS VALIDATION
        // ====================================

        function validateTerms() {

            if (!terms.checked) {

                return showError(
                    terms,
                    "Please agree to the Terms & Conditions."
                );

            }

            return showValid(terms);

        }


        // ====================================
        // REGISTER REAL-TIME VALIDATION
        // ====================================

        fullName.addEventListener(
            "blur",
            validateFullName
        );

        email.addEventListener("blur", function () {

            validateEmail(email);

        });

        phone.addEventListener(
            "blur",
            validatePhone
        );

        password.addEventListener("input", function () {

            updatePasswordStrength();

            validateRegisterPassword();

            if (confirmPassword.value !== "") {

                validateConfirmPassword();

            }

        });

        confirmPassword.addEventListener(
            "input",
            validateConfirmPassword
        );

        terms.addEventListener(
            "change",
            validateTerms
        );


        // ====================================
        // TERMS & CONDITIONS DIALOG
        // ====================================

        const termsDialog =
            document.getElementById("termsDialog");

        const openTerms =
            document.getElementById("openTerms");

        const closeTerms =
            document.getElementById("closeTerms");

        const acceptTerms =
            document.getElementById("acceptTerms");


        if (
            termsDialog &&
            openTerms &&
            closeTerms &&
            acceptTerms
        ) {

            openTerms.addEventListener("click", function (event) {

                event.preventDefault();

                termsDialog.showModal();

            });

            closeTerms.addEventListener("click", function () {

                termsDialog.close();

            });

            acceptTerms.addEventListener("click", function () {

                terms.checked = true;

                validateTerms();

                termsDialog.close();

            });

        }


        // ====================================
        // REGISTER FORM SUBMISSION
        // ====================================

        registerForm.addEventListener("submit", function (event) {

            hideFormMessage();

            const results = [

                validateFullName(),

                validateEmail(email),

                validatePhone(),

                validateRegisterPassword(),

                validateConfirmPassword(),

                validateTerms()

            ];

            // Stop submission if validation fails

            if (!results.every(Boolean)) {

                event.preventDefault();

                showFormMessage(
                    "Please correct the highlighted fields.",
                    true
                );

                focusFirstInvalid(registerForm);

                return;

            }

            // Valid form:
            // Allow submission to PHP backend

            registerButton.disabled = true;

            registerButton.textContent =
                "CREATING ACCOUNT...";

        });

        registerButton.disabled = false;

            }

        });

