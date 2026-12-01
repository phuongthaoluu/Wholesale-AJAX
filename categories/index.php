<?php
    require_once __DIR__ . '/../config/database.php';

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
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Inventory Management</h1>
            <p class="text-muted mb-0">Manage product categories and stock quantities.</p>
        </div>
        <a href="../index.php" class="btn btn-outline-secondary">Back to Home</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Products</p>
                    <h3 id="totalProducts" class="fw-bold mb-0"><?= $totalProducts ?></h3>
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
                    <div class="table-responsive">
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
                                        <tr>
                                            <td><?= (int) $product['product_id'] ?></td>
                                            <td><?= htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><?= number_format((float) $product['price'], 0, '.', ',') ?></td>
                                            <td><?= number_format((int) $product['stock_quantity']) ?></td>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/inventory.js"></script>
</body>
</html>
