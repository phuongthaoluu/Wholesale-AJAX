
<?php
require_once __DIR__ . "/config/database.php";
$search = trim($_GET["search"] ?? "");
$method = $_GET["method"] ?? "reload";
$allowedMethods = ["reload", "ajax", "polling"];

if (!in_array($method, $allowedMethods, true)) {
    $method = "reload";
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
    $stmt->bindValue(
        ":search",
        "%" . $search . "%",
        PDO::PARAM_STR
    );
}

$versionStmt = $pdo->query(
    "SELECT COALESCE(MAX(event_id), 0) FROM change_log"
);

$currentVersion = (int) $versionStmt->fetchColumn();

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJAX Performance Benchmark</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand navbar-dark bg-primary">
        <a class="navbar-brand" href="products.php"> Wholesale Management </a>
        <div class="navbar-nav ml-auto">
            <a class="nav-item nav-link" href="products.php"> Products </a>
            <a class="nav-item nav-link" href="categories/index.php"> Inventory </a>
            <a class="nav-item nav-link active" href="benchmark.php"> Benchmark </a>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>AJAX Performance Benchmark</h2>
        <p class="text-muted">
            Compare Full-Page Reload, AJAX Fetch API,
            and Long Polling.
        </p>

        <div class="card mb-4">
            <div class="card-body">
                <h5>Experiment Settings</h5>
                <form id="benchmarkForm" action="benchmark.php" method="GET" data-version="<?= $currentVersion ?>">
                    <div class="form-group">
                        <label for="methodSelect">Communication Method</label>
                        <select id="methodSelect" name="method" class="form-control">
                            <option value="reload" <?= $method === "reload" ? "selected" : "" ?>>
                                Full-Page Reload
                            </option>
                            <option value="ajax" <?= $method === "ajax" ? "selected" : "" ?>>
                                AJAX (Fetch API)
                            </option>
                            <option value="polling" <?= $method === "polling" ? "selected" : "" ?>>
                                Long Polling
                            </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="searchInput">Product Keyword</label>
                        <input type="text" id="searchInput" name="search" class="form-control" placeholder="Enter product name..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <button type="submit" id="runTestBtn" class="btn btn-primary"> Run Test </button>
                    <div id="benchmarkStatus" class="alert alert-info mt-3 mb-0" role="status" aria-live="polite">
                        Select a method and click Run Test.
                    </div>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5>Product Results</h5>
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

                        <tbody id="benchmarkTableBody">
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No products found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?= (int) $product["product_id"] ?></td>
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
        <div class="card mb-4">
            <div class="card-body">
                <h5>Experimental Metrics</h5>
                <table class="table table-bordered">
                    <tr>
                        <th>Network Payload</th>
                        <td>Measure using Chrome DevTools</td>
                    </tr>
                    <tr>
                        <th>TTFB</th>
                        <td>Measure using Chrome DevTools</td>
                    </tr>
                    <tr>
                        <th>DOM Update</th>
                        <td>Observe how the page is updated</td>
                    </tr>
                </table>
                <p class="text-muted mb-0">
                    Open Chrome DevTools (Ctrl + Shift + I),
                    then inspect the Network and Elements tabs.
                </p>
            </div>
        </div>
    </div>
    <script src="assets/js/benchmark.js"></script>
</body>
</html>