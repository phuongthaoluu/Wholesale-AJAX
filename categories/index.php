<?php
    require_once __DIR__ . '/../config/database.php';

    function getStockClass(int $quantity): string
    {
        if ($quantity === 0) {
            return 'text-bg-danger';
        }

        return $quantity <= 30 ? 'text-bg-warning' : 'text-bg-success';
    }

    // Read the version BEFORE the products, so a change made in between is not missed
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory and Stock Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* The table scrolls inside its card and keeps the header visible */
        .table-wrapper { max-height: 70vh; overflow: auto; position: relative; }
        .table-wrapper thead th { position: sticky; top: 0; z-index: 1; }
        .activity-list { max-height: 260px; overflow-y: auto; }
        /* Yellow flash on a row that has just changed */
        .row-highlight > td { animation: row-flash 4s ease-out; }
        @keyframes row-flash {
            0%, 40% { background-color: #ffe066; }
        }
    </style>
</head>
<<<<<<< Updated upstream
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-semibold">Wholesale Management</span>
        <a href="../products.php" class="btn btn-outline-light btn-sm">Product Search</a>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="fw-bold">Inventory Management</h1>
            <p class="text-muted mb-0">Manage product categories and stock quantities.</p>
=======
<body class="management-page">
    <header class="site-header">
        <div class="header-top">
            <span class="header-label"></span>
            <a href="../products.php" class="brand-logo">
                <img src="../assets/images/logo.svg" alt="BellaSally Wholesale">
            </a>
            
>>>>>>> Stashed changes
        </div>
        <span id="liveStatus" class="badge rounded-pill text-bg-secondary" data-version="<?= $lastVersion ?>">
            Connecting...
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Products</p>
                    <h3 id="totalProducts" class="fw-bold mb-0"><?= number_format($totalProducts) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Categories</p>
                    <h3 id="totalCategories" class="fw-bold mb-0"><?= $totalCategories ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Stock</p>
                    <h3 id="totalStock" class="fw-bold mb-0"><?= number_format($totalStock) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 id="formTitle" class="fw-bold mb-0">Add New Product</h5>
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
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Live Activity</h5>
                </div>
                <ul id="activityList" class="list-group list-group-flush activity-list"></ul>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Add Category</h5>
                </div>

                <div class="card-body">
                    <div id="categoryMessage"></div>

                    <form id="categoryForm" class="input-group">
                        <input type="text" class="form-control" id="category_name" name="category_name" placeholder="New category name" aria-label="New category name" maxlength="100" required>
                        <button type="submit" class="btn btn-primary" id="categoryButton">Add</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Product Inventory</h5>
                </div>

                <div class="card-body">
                    <div id="tableWrapper" class="table-responsive table-wrapper">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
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
                            <tbody id="productTableBody">
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No products found.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $product): ?>
                                        <tr data-product-id="<?= (int) $product['product_id'] ?>">
                                            <td><?= (int) $product['product_id'] ?></td>
                                            <td><?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= number_format((float) $product['price'], 0, '.', ',') ?></td>
                                            <td>
                                                <span class="badge <?= getStockClass((int) $product['stock_quantity']) ?>">
                                                    <?= number_format((int) $product['stock_quantity']) ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($product['updated_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-primary edit-button"
                                                    data-product-id="<?= (int) $product['product_id'] ?>"
                                                    data-product-name="<?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8') ?>"
                                                    data-category-id="<?= (int) $product['category_id'] ?>"
                                                    data-price="<?= htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8') ?>"
                                                    data-stock-quantity="<?= (int) $product['stock_quantity'] ?>"
                                                >
                                                    Edit
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<<<<<<< Updated upstream
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/inventory.js"></script>
<script src="../assets/js/long_polling.js"></script>
=======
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/inventory.js?v=<?= filemtime(__DIR__ . '/../assets/js/inventory.js') ?>"></script>
    <script src="../assets/js/long_polling.js"></script>
>>>>>>> Stashed changes
</body>
</html>
