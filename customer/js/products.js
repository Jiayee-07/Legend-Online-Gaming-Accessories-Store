document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("productSearch");
    const categoryButtons = document.querySelectorAll(".category-btn");
    const productCards = document.querySelectorAll(".catalogue-card");
    const productCount = document.getElementById("productCount");
    const noProducts = document.getElementById("noProducts");

    let selectedCategory = "All Products";

    function filterProducts() {

        const searchText = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        productCards.forEach(function (card) {

            const productName = card.dataset.name;
            const productCategory = card.dataset.category;

            const matchesSearch = productName.includes(searchText);

            const matchesCategory =
                selectedCategory === "All Products" ||
                productCategory === selectedCategory;

            if (matchesSearch && matchesCategory) {
                card.style.display = "";
                visibleCount++;
            } else {
                card.style.display = "none";
            }

        });

        productCount.textContent = visibleCount;

        noProducts.style.display =
            visibleCount === 0 ? "block" : "none";
    }


    searchInput.addEventListener("input", filterProducts);


    categoryButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            categoryButtons.forEach(function (btn) {
                btn.classList.remove("active");
            });

            button.classList.add("active");

            selectedCategory = button.dataset.category;

            filterProducts();

        });

    });

});
