
<?php
require_once __DIR__ . '/../auth/auth_check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/site_navigation.php';

function getStockClass(int $quantity): string
{
    if ($quantity === 0) {
        return 'text-bg-danger';
    }
    return $quantity <= 30 ? 'text-bg-warning' : 'text-bg-success';
}

$lastVersion = (int) $pdo
    ->query("SELECT COALESCE(MAX(event_id), 0) FROM change_log")
    ->fetchColumn();

$stmt = $pdo->query("
    SELECT category_id, category_name
    FROM categories
    ORDER BY category_id ASC
");
$categories = $stmt->fetchAll();

$stmt = $pdo->query("
    SELECT products.*, categories.category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.category_id
    ORDER BY products.product_id DESC
");
$products = $stmt->fetchAll();

$totalProducts = count($products);
$totalCategories = count($categories);
$totalStock = 0;
foreach ($products as $product) {
    $totalStock += (int) $product['stock_quantity'];
}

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
    return "../assets/images/products/" . ($productImages[$name] ?? "default.jpg");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - BellaSally Wholesale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css?v=<?= filemtime(__DIR__ . '/../assets/css/dashboard.css') ?>">
</head>
<body class="management-page workspace-page">
    <div class="workspace-shell" id="workspaceShell">
        <?php renderSiteHeader("../"); ?>
        <div class="workspace-layout">
            <?php renderSiteSidebar("inventory", "../"); ?>
            <main class="workspace-content workspace-inventory">
                <div class="dashboard-main">
                    <div class="dashboard-breadcrumb">Workspace / Inventory</div>
                    <section class="dashboard-banner">
                        <div class="dashboard-banner-content">
                            <p class="dashboard-kicker">BELLASALLY WORKSPACE</p>
                            <h1>Inventory Management.</h1>
                            <p>Good products. Better inventory.</p>
                        </div>
                        <div class="dashboard-banner-end">
                            <i class="fa fa-cubes dashboard-banner-icon" aria-hidden="true"></i>
                            <span id="liveStatus" class="badge rounded-pill text-bg-secondary" data-version="<?= $lastVersion ?>">
                                Connecting...
                            </span>
                        </div>
                    </section>
                    <div class="row g-3 mb-4 inventory-stats">
                        <div class="col-md-4">
                            <div class="card stat-products">
                                <div class="card-body">
                                    <div class="stat-heading">
                                        <p>Total Products</p>
                                        <i class="fa fa-cube" aria-hidden="true"></i>
                                    </div>
                                    <h3 id="totalProducts" class="fw-bold mb-0"><?= number_format($totalProducts) ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card stat-categories">
                                <div class="card-body">
                                    <div class="stat-heading">
                                        <p>Total Categories</p>
                                        <i class="fa fa-th-large" aria-hidden="true"></i>
                                    </div>
                                    <h3 id="totalCategories" class="fw-bold mb-0"><?= $totalCategories ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card stat-stock">
                                <div class="card-body">
                                    <div class="stat-heading">
                                        <p>Total Stock</p>
                                        <i class="fa fa-cubes" aria-hidden="true"></i>
                                    </div>
                                    <h3 id="totalStock" class="fw-bold mb-0"><?= number_format($totalStock) ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="inventory-layout">
                        <div class="inventory-controls">
                            <section class="card dashboard-panel form-panel">
                                <div class="card-header">
                                    <h5 id="formTitle" class="fw-bold mb-0">Add New Product</h5>
                                    <i class="fa fa-plus-circle" aria-hidden="true"></i>
                                </div>
                                <div class="card-body">
                                    <div id="formMessage"></div>
                                    <form id="productForm">
                                        <input type="hidden" id="product_id" name="product_id">
                                        <div class="mb-3">
                                            <label for="product_name" class="form-label">Product Name</label>
                                            <input type="text" class="form-control" id="product_name" name="product_name" maxlength="255" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="category_id" class="form-label">Category</label>
                                            <select class="form-select" id="category_id" name="category_id" required>
                                                <option value="">Select a category</option>
                                                <?php foreach ($categories as $category): ?>
                                                    <option value="<?= htmlspecialchars((string) $category['category_id'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="price" class="form-label">Price (VND)</label>
                                            <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="stock_quantity" class="form-label">Stock Quantity</label>
                                            <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0" step="1" required>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary" id="submitButton">Add Product</button>
                                            <button type="reset" class="btn btn-outline-secondary" id="resetForm">Reset Form</button>
                                        </div>
                                    </form>
                                </div>
                            </section>
                            <section class="card dashboard-panel form-panel">
                                <div class="card-header">
                                    <h5 class="fw-bold mb-0">Add Category</h5>
                                    <i class="fa fa-folder-open-o" aria-hidden="true"></i>
                                </div>
                                <div class="card-body">
                                    <div id="categoryMessage"></div>
                                    <form id="categoryForm" class="input-group">
                                        <input type="text" class="form-control" id="category_name" name="category_name"
                                            placeholder="New category name" aria-label="New category name" maxlength="100" required>
                                        <button type="submit" class="btn btn-primary" id="categoryButton">Add</button>
                                    </form>
                                </div>
                            </section>
                        </div>
                        <div class="inventory-results">
                            <section class="card dashboard-panel results-panel">
                                <div class="card-header">
                                    <h5 class="fw-bold mb-0">Product Inventory</h5>
                                    <i class="fa fa-list-ul" aria-hidden="true"></i>
                                </div>
                                <div class="card-body">
                                    <div id="tableWrapper" class="table-responsive table-wrapper">
                                        <table class="table table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Product Name</th>
                                                    <th>Category</th>
                                                    <th>Price (VND)</th>
                                                    <th>Stock</th>
                                                    <th>Last Updated</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="productTableBody"
                                                data-images="<?= htmlspecialchars(json_encode($productImages), ENT_QUOTES, 'UTF-8') ?>">
                                                <?php if (empty($products)): ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">No products found.</td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php foreach ($products as $product): ?>
                                                        <tr data-product-id="<?= (int) $product['product_id'] ?>">
                                                            <td><?= (int) $product['product_id'] ?></td>
                                                            <td class="inventory-product-name">
                                                                <img class="inventory-thumb"
                                                                    src="<?= htmlspecialchars(getProductImage($product['product_name'], $productImages), ENT_QUOTES, 'UTF-8') ?>"
                                                                    alt="" loading="lazy">
                                                                <?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8') ?>
                                                            </td>
                                                            <td><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= number_format((float) $product['price'], 0, '.', ',') ?></td>
                                                            <td>
                                                                <span class="badge <?= getStockClass((int) $product['stock_quantity']) ?>">
                                                                    <?= number_format((int) $product['stock_quantity']) ?>
                                                                </span>
                                                            </td>
                                                            <td><?= htmlspecialchars($product['updated_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-primary edit-button"
                                                                    data-product-id="<?= (int) $product['product_id'] ?>"
                                                                    data-product-name="<?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8') ?>"
                                                                    data-category-id="<?= (int) $product['category_id'] ?>"
                                                                    data-price="<?= htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8') ?>"
                                                                    data-stock-quantity="<?= (int) $product['stock_quantity'] ?>">Edit</button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </section>
                            <section class="card dashboard-panel activity-panel">
                                <div class="card-header">
                                    <h5 class="fw-bold mb-0">
                                        <i class="fa fa-bolt" aria-hidden="true"></i>
                                        Live Activity
                                    </h5>
                                    <span class="activity-caption">Long Polling</span>
                                </div>
                                <ul id="activityList" class="list-group list-group-flush activity-list"></ul>
                            </section>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <footer class="site-footer">
            <div class="footer-inner">
                <h2 class="footer-heading">Where To Find Us</h2>
                <div class="footer-row">
                    <span class="footer-item footer-item--fb">
                        <span class="footer-badge">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V12H8v3h2v7h3v-7h2.2l.8-3H13V9.5c0-.28.22-.5.5-.5z"/>
                            </svg>
                        </span>
                        <span>BellaSally Official</span>
                    </span>
                    <span class="footer-item footer-item--mail">
                        <span class="footer-badge">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="M3 7l9 6 9-6"/>
                            </svg>
                        </span>
                        <span>concierge@bellasally.vn</span>
                    </span>
                    <span class="footer-item footer-item--shop">
                        <span class="footer-badge">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="M6 7h12l1 12H5L6 7z"/>
                                <path d="M9 7a3 3 0 0 1 6 0"/>
                            </svg>
                        </span>
                        <span>Trusted Wholesale Partner</span>
                    </span>
                </div>
                <small class="footer-copy">© 2026 · Wholesale Management System</small>
            </div>
        </footer>
    </div>
    <script src="../assets/js/dashboard.js?v=<?= filemtime(__DIR__ . '/../assets/js/dashboard.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/inventory.js?v=<?= filemtime(__DIR__ . '/../assets/js/inventory.js') ?>"></script>
    <script src="../assets/js/long_polling.js"></script>
</body>
</html>