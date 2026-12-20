
<?php
require_once __DIR__ . '/../config/database.php';

// ============================================
// LOAD ACTIVE CATEGORIES FROM DATABASE
// ============================================

$categories = array_merge(
    ['All Products'],
    $pdo->query(
        "SELECT category_name
         FROM categories
         WHERE status = 'active'
         ORDER BY sort_order, category_id"
    )->fetchAll(PDO::FETCH_COLUMN)
);


// ============================================
// LOAD ACTIVE PRODUCTS FROM DATABASE
// ============================================

$sql = "SELECT
            p.product_id AS id,
            p.product_name AS name,
            c.category_name AS category,
            COALESCE(v.sale_price, v.price) AS price,
            v.variant_id,
            v.stock_quantity,

            (
                SELECT i.image_path
                FROM product_images i
                WHERE i.product_id = p.product_id
                ORDER BY
                    i.is_primary DESC,
                    i.sort_order,
                    i.image_id
                LIMIT 1
            ) AS image

        FROM products p

        JOIN categories c
            ON c.category_id = p.category_id

        JOIN product_variants v
            ON v.variant_id = (
                SELECT v2.variant_id
                FROM product_variants v2
                WHERE v2.product_id = p.product_id
                AND v2.status = 'active'
                ORDER BY
                    (v2.variant_name = 'Default') DESC,
                    v2.variant_id
                LIMIT 1
            )

        WHERE p.status = 'active'
        AND c.status = 'active'

        ORDER BY p.product_id";

$products = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Products | LEGEND GAMING</title>

    <link rel="stylesheet" href="css/style.css?v=3">
    <link rel="stylesheet" href="css/products.css">

</head>

<body>

   <?php require __DIR__ . '/includes/header.php'; ?>

    <main>

        <!-- ============================================
             PRODUCT CATALOGUE
        ============================================= -->

        <section
            class="product-catalogue"
            id="productCatalogue"
        >

            <!-- CATALOGUE HEADING -->

            <div class="catalogue-heading">

                <div>

                    <p class="section-label">
                        OUR COLLECTION
                    </p>

                    <h2>Gaming Products</h2>

                    <p>
                        Find the right gear for your next
                        gaming session.
                    </p>

                </div>

                <!-- DYNAMIC PRODUCT COUNT -->

                <div class="product-total">

                    <span id="productCount">
                        <?php echo count($products); ?>
                    </span>

                    <small>Products Available</small>

                </div>

            </div>


            <!-- ============================================
                 SEARCH BAR
            ============================================= -->

            <div class="product-search">

                <span>⌕</span>

                <input
                    type="text"
                    id="productSearch"
                    placeholder="Search for gaming products..."
                >

            </div>


            <!-- ============================================
                 DYNAMIC CATEGORY FILTER
            ============================================= -->

            <div class="category-filters">

                <?php foreach ($categories as $index => $category): ?>

                    <button
                        class="category-btn <?php echo $index === 0 ? 'active' : ''; ?>"
                        data-category="<?php echo htmlspecialchars($category); ?>"
                    >

                        <?php echo htmlspecialchars($category); ?>

                    </button>

                <?php endforeach; ?>

            </div>


            <!-- ============================================
                 DYNAMIC PRODUCT GRID
            ============================================= -->

            <div class="product-grid">

                <?php foreach ($products as $product): ?>

                    <div
                        class="catalogue-card"
                        data-name="<?php echo htmlspecialchars(strtolower($product['name'])); ?>"
                        data-category="<?php echo htmlspecialchars($product['category']); ?>"
                    >

                        <!-- PRODUCT IMAGE -->

                        <div class="catalogue-image">

                            <img
                                src="<?php echo htmlspecialchars(
                                    $product['image'] ?? 'images/gaming.jpg',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>"

                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                            >

                            <!-- PRODUCT CATEGORY TAG -->

                            <span class="product-tag">

                                <?php echo htmlspecialchars($product['category']); ?>

                            </span>

                        </div>


                        <!-- PRODUCT INFORMATION -->

                        <div class="catalogue-info">

                            <!-- PRODUCT NAME -->

                            <h3>

                                <?php echo htmlspecialchars($product['name']); ?>

                            </h3>


                            <!-- PRODUCT PRICE -->

                            <p class="catalogue-price">

                                RM <?php echo number_format($product['price'], 2); ?>

                            </p>


                            <!-- PRODUCT ACTION BUTTONS -->

                            <div class="catalogue-actions">

                                <!-- VIEW PRODUCT DETAILS -->

                                <a
                                    href="product-details.php?id=<?php echo (int) $product['id']; ?>"
                                    class="details-btn"
                                >

                                    View Details

                                </a>


                                <!-- ADD TO CART -->

                                <button
                                    class="add-cart-btn"
                                    onclick='addToCart(
                                        <?php echo json_encode(
                                            $product["name"],
                                            JSON_HEX_APOS |
                                            JSON_HEX_QUOT |
                                            JSON_HEX_TAG |
                                            JSON_HEX_AMP
                                        ); ?>,
                                        <?php echo (float) $product["price"]; ?>
                                    )'
                                >

                                    Add to Cart +

                                </button>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>


            <!-- ============================================
                 NO PRODUCTS FOUND
            ============================================= -->

            <div
                id="noProducts"
                class="no-products"
                style="display:<?php echo $products ? 'none' : 'block'; ?>;"
            >

                <h3>No Products Found</h3>

                <p>
                    Try another product name or category.
                </p>

            </div>

        </section>

    </main>


    <!-- ============================================
         FOOTER
    ============================================= -->

    <footer class="footer">

        <p>
            © 2026 LEGEND GAMING. All Rights Reserved.
        </p>

        <p>
            Technology meets simplicity.
        </p>

    </footer>


    <!-- ============================================
         JAVASCRIPT FILES
    ============================================= -->

    <script src="js/main.js?v=3"></script>
    <script src="js/products.js"></script>

</body>

</html>
