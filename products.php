<?php
require_once __DIR__ . "/config/database.php";
$search = is_string($_GET["search"] ?? "") ? trim($_GET["search"] ?? "") : "";
$method = $_GET["method"] ?? "ajax";
if (!in_array($method, ["reload", "ajax"], true)) {
    $method = "ajax";
}
$categories = $pdo->query("SELECT category_name FROM categories GROUP BY category_name ORDER BY MIN(category_id) ASC")->fetchAll(PDO::FETCH_COLUMN);
$categoryFilter = $_GET["category"] ?? "";
if (!in_array($categoryFilter, $categories, true)) {
    $categoryFilter = "";
}
$sql = "
    SELECT
        p.product_id,
        p.product_name,
        c.category_name,
        p.price,
        p.stock_quantity
    FROM products p
    INNER JOIN categories c
        ON p.category_id = c.category_id
";
if ($search !== "") {
    $sql .= " WHERE p.product_name LIKE :search";
}
$sql .= " ORDER BY p.product_id ASC";
$stmt = $pdo->prepare($sql);
if ($search !== "") {
    $stmt->bindValue(":search", "%" . $search . "%", PDO::PARAM_STR);
}
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
$visibleCount = count(array_filter($products, fn($product) => $categoryFilter === "" || $product["category_name"] === $categoryFilter));
$productImages = [
    "nuoc suoi" => "nuoc-suoi.jpg",
    "nuoc ngot pepsi" => "nuoc-ngot-pepsi.jpg",
    "nuoc cam" => "nuoc-cam.jpg",
    "banh quy" => "banh-quy.jpg",
    "keo sua" => "keo-sua.jpg",
    "ly nhua" => "ly-nhua.jpg",
    "hop dung thuc pham" => "hop-dung-thuc-pham.jpg",
    "mi goi" => "mi-goi.jpg",
    "gao tui 5kg" => "gao-tui-5kg.jpg",
    "but bi" => "but-bi.jpg"
];
function getProductImage($productName, $productImages)
{
    $name = strtolower(trim($productName));
    $name = preg_replace('/\s*-\s*lo\s+\d+$/', '', $name);
    return "assets/images/products/" . ($productImages[$name] ?? "default.jpg");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management - BellaSally Wholesale</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="header-top">
            <span class="header-label"></span>
            <a href="products.php" class="brand-logo">
                <img src="assets/images/logo.svg" alt="BellaSally Wholesale">
            </a>
            <a href="#searchInput" class="header-search" aria-label="Search products">
                <svg width="22" height="22" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round">
                    <circle cx="10.5" cy="10.5" r="6.5" />
                    <path d="M16 16L21 21" />
                </svg>
            </a>
        </div>
        <nav class="site-nav">
            <a href="products.php" class="active" aria-current="page">Products</a>
            <a href="categories/index.php">Inventory</a>
            <a href="benchmark.php">Benchmark</a>
        </nav>
    </header>
    <section class="hero-banner">
        <div class="hero-content">
            <p class="hero-kicker">THE EVERYDAY COLLECTION</p>
            <h1>
                GOOD<br>
                PRODUCTS.
                <span>GREAT VALUE.</span>
            </h1>
            <p class="hero-description">Your everyday wholesale essentials.</p>
        </div>
        <div class="hero-image">
            <img src="assets/images/hero-products.webp" alt="Milk and snack illustration">
        </div>
    </section>
    <main class="catalog-main">
        <h2 class="catalog-title">All Products.</h2>
        <form action="products.php" method="GET" id="searchForm">
            <input type="hidden" name="method" id="searchMethod" value="<?= htmlspecialchars($method, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="category" id="categoryFilter" value="<?= htmlspecialchars($categoryFilter, ENT_QUOTES, 'UTF-8') ?>">
            <div class="catalog-search">
                <svg width="22" height="22" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" aria-hidden="true">
                    <circle cx="10.5" cy="10.5" r="6.5" />
                    <path d="M16 16L21 21" />
                </svg>
                <input type="text" id="searchInput" name="search"
                    placeholder="Search for a product..."
                    aria-label="Search products"
                    value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="catalog-search-btn" id="searchBtn">Search</button>
            </div>
            <div class="search-methods">
                <span>Search method</span>
                <div class="search-actions">
                    <button type="button" class="method-btn" id="reloadBtn"
                        aria-pressed="<?= $method === "reload" ? "true" : "false" ?>">Full Reload</button>
                    <button type="button" class="method-btn" id="ajaxSearchBtn"
                        aria-pressed="<?= $method === "ajax" ? "true" : "false" ?>">AJAX Fetch</button>
                    <a href="products.php" class="method-btn">Reset</a>
                </div>
            </div>
        </form>
        <div class="catalog-filters" id="catalogFilters" role="group" aria-label="Product categories">
            <button type="button" class="method-btn category-btn" data-category=""
                aria-pressed="<?= $categoryFilter === "" ? "true" : "false" ?>">All</button>
            <?php foreach ($categories as $category): ?>
                <button type="button" class="method-btn category-btn"
                    data-category="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>"
                    aria-pressed="<?= $categoryFilter === $category ? "true" : "false" ?>">
                    <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>
                </button>
            <?php endforeach; ?>
        </div>
        <p class="catalog-count" id="productCount" aria-live="polite"><?= $visibleCount ?> <?= $visibleCount === 1 ? "product" : "products" ?></p>
        <div class="product-grid" id="productGrid"
            data-images="<?= htmlspecialchars(json_encode($productImages), ENT_QUOTES, 'UTF-8') ?>">
            <?php if (empty($products)): ?>
                <div class="product-message">No products found.</div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <article class="product-card"
                        data-category="<?= htmlspecialchars($product["category_name"], ENT_QUOTES, 'UTF-8') ?>"
                        <?= $categoryFilter !== "" && $product["category_name"] !== $categoryFilter ? "hidden" : "" ?>>
                        <img src="<?= htmlspecialchars(getProductImage($product["product_name"], $productImages), ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($product["product_name"], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                        <span class="product-category"> <?= htmlspecialchars($product["category_name"], ENT_QUOTES, "UTF-8") ?> </span>
                        <h3 class="product-name"> <?= htmlspecialchars($product["product_name"], ENT_QUOTES, "UTF-8") ?> </h3>
                        <span class="product-price"> <?= number_format($product["price"], 0, ",", ".") ?> ₫ </span>
                        <span class="product-stock"> <?= (int) $product["stock_quantity"] ?> in stock · #<?= (int) $product["product_id"] ?> </span>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <p class="product-message" id="filterEmpty" <?= empty($products) || $visibleCount > 0 ? "hidden" : "" ?>>No products found in this category.</p>
    </main>
    <footer class="site-footer">
        <strong>BellaSally Wholesale</strong>
        <span>Your Trust, Our Promise.</span>
        <small>© 2026 · Wholesale Management System</small>
    </footer>
    <script src="assets/js/ajax_search.js?v=<?= filemtime(__DIR__ . '/assets/js/ajax_search.js') ?>"></script>
</body>
</html>