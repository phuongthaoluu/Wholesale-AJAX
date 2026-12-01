
<?php
require_once __DIR__ . "/config/database.php";
$search = trim($_GET["search"] ?? "");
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
    <div class="container mt-4">
        <h2 class="mb-4">Product Management</h2>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Product List</h5>
                <form action="products.php" method="GET" class="form-inline mb-3">
                    <input
                        type="text"
                        id="searchInput"
                        name="search"
                        class="form-control mr-2"
                        placeholder="Search products..."
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-primary"> Search </button>
                    <button type="button" id="ajaxSearchBtn" class="btn btn-success ml-2"> AJAX Search </button>
                    <a href="products.php" class="btn btn-secondary ml-2"> Reset </a>
                </form>
                <div class="product-grid" id="productGrid"
                    data-images="<?= htmlspecialchars(json_encode($productImages), ENT_QUOTES, 'UTF-8') ?>">
                    <?php if (empty($products)): ?>
                        <div class="product-message">No products found.</div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <article class="product-card">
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
            </div>
        </div>
    </div>
    <script src="assets/js/ajax_search.js?v=<?= filemtime(__DIR__ . '/assets/js/ajax_search.js') ?>"></script>
</body>
</html>