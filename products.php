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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management - Wholesale AJAX</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand navbar-dark bg-primary">
        <a class="navbar-brand" href="products.php">
            Wholesale Management
        </a>
        <div class="navbar-nav ml-auto">
            <a class="nav-item nav-link active" href="products.php"> Products</a>
            <a class="nav-item nav-link" href="categories/index.php">  Inventory </a>
            <a class="nav-item nav-link" href="benchmark.php"> Benchmark</a>
        </div>
    </nav>
    <div class="container mt-4">
        <h2 class="mb-4">Product Management</h2>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Product List</h5>
                <form action="products.php" method="GET" class="form-inline mb-3">
                    <input type="text" id="searchInput" name="search" class="form-control mr-2" placeholder="Search products..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <button type="button" id="ajaxSearchBtn" class="btn btn-success ml-2"> AJAX Search</button>
                    <a href="products.php" class="btn btn-secondary ml-2"> Reset</a>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price (VND)</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody id="productTableBody">
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No products found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td>
                                            <?= (int) $product["product_id"] ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($product["product_name"], ENT_QUOTES, "UTF-8") ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($product["category_name"], ENT_QUOTES, "UTF-8") ?>
                                        </td>
                                        <td>
                                            <?= number_format($product["price"], 0, ",", ".") ?>
                                        </td>
                                        <td>
                                            <?= (int) $product["stock_quantity"] ?>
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
    <script src="assets/js/ajax_search.js"></script>
</body>
</html>