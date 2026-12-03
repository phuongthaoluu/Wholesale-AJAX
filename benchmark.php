<?php

require_once __DIR__ . "/auth/auth_check.php";
require_once __DIR__ . "/config/database.php";
$search = is_string($_GET["search"] ?? "") ? trim($_GET["search"] ?? "") : "";
$method = $_GET["method"] ?? "reload";
$allowedMethods = ["reload", "ajax", "polling"];
if (!in_array($method, $allowedMethods, true)) {
    $method = "reload";
}
$versionStmt = $pdo->query("SELECT COALESCE(MAX(event_id), 0) FROM change_log");
$currentVersion = (int) $versionStmt->fetchColumn();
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
    <title>Performance Benchmark - BellaSally Wholesale</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="management-page">
    <header class="site-header">
        <div class="header-top">
            <span class="header-label"></span>
            <a href="products.php" class="brand-logo">
                <img src="assets/images/logo.svg" alt="BellaSally Wholesale">
            </a>
            <a href="logout.php" class="logout-btn">
                <i class="fa fa-sign-out"></i>
                Logout
            </a>
            
        </div>
        <nav class="site-nav">
            <a href="products.php">Products</a>
            <a href="categories/index.php">Inventory</a>
            <a href="benchmark.php" class="active" aria-current="page">Benchmark</a>
        </nav>
    </header>
    <div class="container mt-4">
        <h1 class="management-title">Performance Benchmark</h1>
        <p class="text-muted">Compare three client-server communication methods.</p>
        <div class="benchmark-methods" role="group" aria-label="Communication method">
            <button type="button" class="method-btn" data-method="reload"
                aria-pressed="<?= $method === "reload" ? "true" : "false" ?>">Full Reload</button>
            <button type="button" class="method-btn" data-method="ajax"
                aria-pressed="<?= $method === "ajax" ? "true" : "false" ?>">AJAX Fetch</button>
            <button type="button" class="method-btn" data-method="polling"
                aria-pressed="<?= $method === "polling" ? "true" : "false" ?>">Long Polling</button>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Experiment Settings</h5>
            </div>
            <div class="card-body">
                <form id="benchmarkForm" action="benchmark.php" method="GET" data-version="<?= $currentVersion ?>">
                    <div class="form-group" hidden>
                        <label for="methodSelect">Communication Method</label>
                        <select id="methodSelect" name="method" class="form-control">
                            <option value="reload" <?= $method === "reload" ? "selected" : "" ?>>Full-Page Reload</option>
                            <option value="ajax" <?= $method === "ajax" ? "selected" : "" ?>>AJAX (Fetch API)</option>
                            <option value="polling" <?= $method === "polling" ? "selected" : "" ?>>Long Polling</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="searchInput">Product Keyword</label>
                        <input type="text" id="searchInput" name="search" class="form-control"
                            placeholder="Enter product name..."
                            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <button type="submit" id="runTestBtn" class="btn btn-primary">Run Test</button>
                    <div id="benchmarkStatus" class="alert alert-info mt-3 mb-0" role="status" aria-live="polite">
                        Select a method and click Run Test.
                    </div>
                </form>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Product Results</h5>
            </div>
            <div class="card-body">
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
                                    <td colspan="5" class="text-center text-muted">No products found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?= (int) $product["product_id"] ?></td>
                                        <td><?= htmlspecialchars($product["product_name"], ENT_QUOTES, "UTF-8") ?></td>
                                        <td><?= htmlspecialchars($product["category_name"], ENT_QUOTES, "UTF-8") ?></td>
                                        <td><?= number_format($product["price"], 0, ",", ".") ?></td>
                                        <td><?= (int) $product["stock_quantity"] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Experimental Metrics</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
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
                </div>
                <p class="text-muted mb-0">
                    Open Chrome DevTools (Ctrl + Shift + I), then inspect the Network and Elements tabs.
                </p>
            </div>
        </div>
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
    <script src="assets/js/benchmark.js"></script>
    <script>
        const benchmarkMethodControl = document.getElementById("methodSelect");
        const benchmarkMethodButtons = document.querySelectorAll(".benchmark-methods button");
        function syncBenchmarkMethodButtons() {
            benchmarkMethodButtons.forEach(button => {
                button.setAttribute("aria-pressed", String(button.dataset.method === benchmarkMethodControl.value));
            });
        }
        benchmarkMethodButtons.forEach(button => {
            button.addEventListener("click", function () {
                if (document.getElementById("runTestBtn").disabled || benchmarkMethodControl.value === button.dataset.method) {
                    return;
                }
                benchmarkMethodControl.value = button.dataset.method;
                benchmarkMethodControl.dispatchEvent(new Event("change", { bubbles: true }));
            });
        });
        benchmarkMethodControl.addEventListener("change", syncBenchmarkMethodButtons);
        syncBenchmarkMethodButtons();
    </script>
</body>
</html>