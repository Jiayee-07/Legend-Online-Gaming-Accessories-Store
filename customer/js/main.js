
// ============================================
// LEGEND GAMING - MAIN JAVASCRIPT
// ============================================

document.addEventListener("DOMContentLoaded", function () {

    console.log("LEGEND Gaming - Main JS Loaded");


    // ========================================
    // 1. MOBILE NAVIGATION
    // ========================================

    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    if (menuToggle && navLinks) {

        menuToggle.addEventListener("click", function () {

            const isOpen = navLinks.classList.toggle("show");

            menuToggle.setAttribute("aria-expanded", String(isOpen));

            menuToggle.textContent = isOpen ? "✕" : "☰";

        });

    }


    // ========================================
    // 2. CUSTOMER ACCOUNT DROPDOWN
    // ========================================

    const accountButton = document.getElementById("accountButton");
    const accountMenu = document.getElementById("accountMenu");

    if (accountButton && accountMenu) {

        function closeAccountMenu() {

            accountMenu.hidden = true;

            accountButton.setAttribute("aria-expanded", "false");

        }

        // Open or close dropdown

        accountButton.addEventListener("click", function (event) {

            event.stopPropagation();

            const isOpen = accountMenu.hidden;

            accountMenu.hidden = !isOpen;

            accountButton.setAttribute("aria-expanded", String(isOpen));

        });

        // Close when clicking outside

        document.addEventListener("click", function (event) {

            if (
                !accountButton.contains(event.target) &&
                !accountMenu.contains(event.target)
            ) {

                closeAccountMenu();

            }

        });

        // Close when pressing Escape

        document.addEventListener("keydown", function (event) {

            if (event.key === "Escape" && !accountMenu.hidden) {

                closeAccountMenu();

                accountButton.focus();

            }

        });

        console.log("Account Dropdown Ready");

    }


    // ========================================
    // 3. WELCOME NOTIFICATION
    // ========================================

    const welcomeToast = document.getElementById("welcomeToast");

    if (welcomeToast) {

        setTimeout(function () {

            welcomeToast.remove();

        }, 5000);

    }

});
