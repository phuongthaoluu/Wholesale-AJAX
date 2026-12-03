<?php
require_once __DIR__ . "/auth/auth_check.php";
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/site_navigation.php";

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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css?v=<?= filemtime(__DIR__ . '/assets/css/dashboard.css') ?>">
    <style>
        .measurement-form {
            margin-bottom: 20px;
        }

        .measurement-mode {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            padding: 14px;
            background: #FFF5F8;
            border-radius: 10px;
        }

        .measurement-mode label {
            margin: 0;
        }

        .measurement-mode select {
            width: auto;
            max-width: 100%;
        }

        .measurement-mode p {
            flex-basis: 100%;
        }

        .measurement-form .form-control:disabled {
            opacity: 1;
            background-color: #F9F5F7;
            color: #38212C;
        }

        .measurement-history .table {
            min-width: 900px;
        }

        .measurement-meta {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .measurement-form label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #704154;
            margin-bottom: 6px;
        }

        .measurement-form .metric-card {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .measurement-form .metric-card .form-control {
            background: white;
            font-size: 14px;
            min-height: 44px;
            height: auto;
        }

        .measurement-form .metric-card p {
            font-size: 12px;
        }

        .measurement-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .measurement-actions .btn {
            white-space: normal;
        }

        .measurement-history {
            margin-bottom: 20px !important;
        }

        .measurement-history .table {
            font-size: 13px;
            margin: 0;
        }

        .measurement-history .table th {
            white-space: nowrap;
            background: #FCE4EC;
            color: #880E4F;
        }

        .measurement-history .table td {
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .measurement-history .table-responsive {
            max-height: 380px;
            overflow: auto;
        }

        .measurement-history .table th {
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .measurement-history h6 {
            color: #880E4F;
            font-weight: 700;
            margin: 18px 0 10px;
        }

        .measurement-hint {
            color: #806675;
            font-size: 13px;
            line-height: 1.5;
            margin: 0 0 14px;
        }

        #measurementMessage {
            font-size: 13px;
            margin: 10px 0 0;
        }

        @media (max-width: 768px) {
            .measurement-meta {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 480px) {
            .measurement-actions .btn {
                flex: 1 1 100%;
            }
        }
    </style>
</head>

<body class="management-page workspace-page">
    <div class="workspace-shell" id="workspaceShell">
        <?php renderSiteHeader(); ?>
        <div class="workspace-layout">
            <?php renderSiteSidebar("benchmark"); ?>
            <main class="workspace-content workspace-benchmark">
                <div class="dashboard-main">
                    <div class="dashboard-breadcrumb">Workspace / Benchmark</div>
                    <section class="dashboard-banner">
                        <div class="dashboard-banner-content">
                            <p class="dashboard-kicker">BELLASALLY WORKSPACE</p>
                            <h1>Performance Benchmark.</h1>
                        </div>
                        <div class="dashboard-banner-end">
                            <i class="fa fa-bar-chart dashboard-banner-icon" aria-hidden="true"></i>
                        </div>
                    </section>
                    <div class="dashboard-section-heading">
                        <h2>Communication Methods</h2>
                    </div>
                    <div class="benchmark-methods" role="group" aria-label="Communication method">
                        <button type="button" class="method-btn benchmark-reload" data-method="reload"
                            aria-pressed="<?= $method === "reload" ? "true" : "false" ?>">
                            <span class="benchmark-method-top">
                                <i class="fa fa-refresh" aria-hidden="true"></i>
                                <span class="method-indicator"></span>
                            </span>
                            <span class="benchmark-method-name">Full Reload</span>
                            <span class="benchmark-method-description">Reload the entire page</span>
                        </button>
                        <button type="button" class="method-btn benchmark-ajax" data-method="ajax"
                            aria-pressed="<?= $method === "ajax" ? "true" : "false" ?>">
                            <span class="benchmark-method-top">
                                <i class="fa fa-exchange" aria-hidden="true"></i>
                                <span class="method-indicator"></span>
                            </span>
                            <span class="benchmark-method-name">AJAX Fetch</span>
                            <span class="benchmark-method-description">Update results without reloading</span>
                        </button>
                        <button type="button" class="method-btn benchmark-polling" data-method="polling"
                            aria-pressed="<?= $method === "polling" ? "true" : "false" ?>">
                            <span class="benchmark-method-top">
                                <i class="fa fa-signal" aria-hidden="true"></i>
                                <span class="method-indicator"></span>
                            </span>
                            <span class="benchmark-method-name">Long Polling</span>
                            <span class="benchmark-method-description">Receive live product updates</span>
                        </button>
                    </div>
                    <section class="card dashboard-panel benchmark-search-panel">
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
                                <label for="searchInput" class="benchmark-search-label">Product Keyword</label>
                                <div class="benchmark-search-controls">
                                    <div class="benchmark-input">
                                        <i class="fa fa-search" aria-hidden="true"></i>
                                        <input type="text" id="searchInput" name="search" class="form-control"
                                            placeholder="Enter product name..."
                                            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
                                    </div>
                                    <button type="submit" id="runTestBtn" class="btn btn-primary">Run Test</button>
                                </div>
                                <div id="benchmarkStatus" class="alert alert-info mt-3 mb-0" role="status" aria-live="polite">
                                    Select a method and click Run Test.
                                </div>
                            </form>
                        </div>
                    </section>
                    <section class="card dashboard-panel results-panel">
                        <div class="card-header">
                            <h5 class="fw-bold mb-0">Product Results</h5>
                            <i class="fa fa-list-ul" aria-hidden="true"></i>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table-wrapper">
                                <table class="table table-hover">
                                    <thead>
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
                    </section>

                    <div class="dashboard-section-heading metrics-heading">
                        <h2>Experimental Metrics</h2>
                    </div>
                    <section class="card dashboard-panel measurement-form">
                        <div class="card-body">
                            <div class="measurement-mode">
                                <label for="measurementMode">Measurement Mode</label>
                                <select id="measurementMode" class="form-control">
                                    <option value="auto">Auto Measurement</option>
                                    <option value="manual">Manual Measurement (DevTools)</option>
                                </select>
                            </div>
                            <form id="measurementForm">
                                <div class="measurement-meta">
                                    <div>
                                        <label for="measurementMethod">Measured Method</label>
                                        <select id="measurementMethod" class="form-control" required>
                                            <option value="reload" <?= $method === "reload" ? "selected" : "" ?>>Full Reload</option>
                                            <option value="ajax" <?= $method === "ajax" ? "selected" : "" ?>>AJAX Fetch</option>
                                            <option value="polling" <?= $method === "polling" ? "selected" : "" ?>>Long Polling</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="measurementKeyword">Measured Keyword</label>
                                        <input id="measurementKeyword" type="text" class="form-control" maxlength="255" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g. Pepsi">
                                    </div>
                                    <div>
                                        <label for="measurementScenario">Scenario</label>
                                        <select id="measurementScenario" class="form-control" required></select>
                                    </div>
                                </div>
                                <p id="measurementScope" class="measurement-hint"></p>
                                <div class="benchmark-metrics">
                                    <article class="metric-card metric-payload">
                                        <div class="metric-top">
                                            <i class="fa fa-database" aria-hidden="true"></i>
                                            <span>kB</span>
                                        </div>
                                        <h3>Network Payload</h3>
                                        <label for="measurementSize">Primary request size (kB)</label>
                                        <input id="measurementSize" type="number" class="form-control" min="0" step="any" required placeholder="Enter size">
                                        <label for="measurementTotal">Total related transfer (kB, optional)</label>
                                        <input id="measurementTotal" type="number" class="form-control" min="0" step="any" placeholder="Include related requests">
                                        <p>Use transferred size, not decoded resource size. Auto totals may be unavailable for CDN resources.</p>
                                    </article>
                                    <article class="metric-card metric-ttfb">
                                        <div class="metric-top">
                                            <i class="fa fa-clock-o" aria-hidden="true"></i>
                                            <span>MS</span>
                                        </div>
                                        <h3>TTFB</h3>
                                        <label for="measurementTTFB">Primary request TTFB (ms)</label>
                                        <input id="measurementTTFB" type="number" class="form-control" min="0" step="any" required placeholder="Enter TTFB">
                                        <p>Use Timing / Waiting for server response. For a polling request, this includes the server wait.</p>
                                    </article>
                                    <article class="metric-card metric-dom">
                                        <div class="metric-top">
                                            <i class="fa fa-code" aria-hidden="true"></i>
                                            <span>BEHAVIOR</span>
                                        </div>
                                        <h3>DOM Update</h3>
                                        <label for="measurementDom">Observed behavior</label>
                                        <select id="measurementDom" class="form-control" required>
                                            <option value="">Select observed behavior</option>
                                            <option value="Full-page reload">Full-page reload</option>
                                            <option value="Partial DOM update">Partial DOM update</option>
                                            <option value="No DOM update">No DOM update</option>
                                        </select>
                                        <p>Auto records the DOM operation; verify visually in DevTools.</p>
                                    </article>
                                </div>
                                <div class="measurement-actions">
                                    <button type="submit" id="saveMeasurement" class="btn btn-primary">
                                        <i class="fa fa-save" aria-hidden="true"></i> Save Result
                                    </button>
                                    <button type="button" id="exportMeasurements" class="btn btn-outline-primary" disabled>
                                        <i class="fa fa-download" aria-hidden="true"></i> Export CSV
                                    </button>
                                    <button type="button" id="clearMeasurements" class="btn btn-outline-secondary" disabled>Clear History</button>
                                </div>
                                <p id="measurementMessage" role="status" aria-live="polite"></p>
                            </form>
                        </div>
                    </section>
                    <section class="card dashboard-panel measurement-history">
                        <div class="card-header">
                            <h5 class="mb-0">Experiment History</h5>
                            <span id="measurementCount">0 runs</span>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Run</th>
                                            <th>Source</th>
                                            <th>Method</th>
                                            <th>Scenario</th>
                                            <th>Keyword</th>
                                            <th>Size (kB)</th>
                                            <th>Total (kB)</th>
                                            <th>TTFB (ms)</th>
                                            <th>DOM Update</th>
                                            <th>DOM JS (ms)</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="measurementRows"></tbody>
                                </table>
                            </div>
                            <h6>Average by Source, Method, Scenario and Keyword</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Source</th>
                                            <th>Method</th>
                                            <th>Scenario</th>
                                            <th>Keyword</th>
                                            <th>Runs</th>
                                            <th>Avg. Size (kB)</th>
                                            <th>Avg. Total (kB)</th>
                                            <th>Avg. TTFB (ms)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="measurementAverages"></tbody>
                                </table>
                            </div>
                        </div>
                    </section>

                    <section class="card dashboard-panel experiment-guide">
                        <div class="card-header">
                            <h5 class="fw-bold mb-0">
                                <i class="fa fa-flask" aria-hidden="true"></i>
                                Experiment Guide
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="experiment-step">
                                <span class="step-number">01</span>
                                <div>
                                    <h6>Open Chrome DevTools</h6>
                                    <p>Press Ctrl + Shift + I and open the Network tab.</p>
                                </div>
                            </div>
                            <div class="experiment-step">
                                <span class="step-number">02</span>
                                <div>
                                    <h6>Prepare the experiment</h6>
                                    <p>Enable Preserve log and Disable cache. Use the same dataset, keyword and network conditions.</p>
                                </div>
                            </div>
                            <div class="experiment-step">
                                <span class="step-number">03</span>
                                <div>
                                    <h6>Run the selected method</h6>
                                    <p>Inspect the request size and Timing information. For Long Polling, update a product in the Inventory tab.</p>
                                </div>
                            </div>
                            <div class="experiment-step">
                                <span class="step-number">04</span>
                                <div>
                                    <h6>Observe and record</h6>
                                    <p>Inspect the Elements tab and record the DOM update behavior. Record polling wait time separately from update delay.</p>
                                </div>
                            </div>
                        </div>
                    </section>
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
                                <path d="M13.5 9H16V6h-2.5C11.57 6 10 7.57 10 9.5V12H8v3h2v7h3v-7h2.2l.8-3H13V9.5c0-.28.22-.5.5-.5z" />
                            </svg>
                        </span>
                        <span>BellaSally Official</span>
                    </span>
                    <span class="footer-item footer-item--mail">
                        <span class="footer-badge">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="M3 7l9 6 9-6" />
                            </svg>
                        </span>
                        <span>concierge@bellasally.vn</span>
                    </span>
                    <span class="footer-item footer-item--shop">
                        <span class="footer-badge">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="M6 7h12l1 12H5L6 7z" />
                                <path d="M9 7a3 3 0 0 1 6 0" />
                            </svg>
                        </span>
                        <span>Trusted Wholesale Partner</span>
                    </span>
                </div>
                <small class="footer-copy">© 2026 · Wholesale Management System</small>
            </div>
        </footer>
    </div>
    <script src="assets/js/dashboard.js?v=<?= filemtime(__DIR__ . '/assets/js/dashboard.js') ?>"></script>
    <script src="assets/js/benchmark.js?v=<?= filemtime(__DIR__ . '/assets/js/benchmark.js') ?>"></script>
    <script>
        const benchmarkMethodControl = document.getElementById("methodSelect");
        const benchmarkMethodButtons = document.querySelectorAll(".benchmark-methods button");

        function syncBenchmarkMethodButtons() {
            benchmarkMethodButtons.forEach(button => {
                button.setAttribute("aria-pressed", String(button.dataset.method === benchmarkMethodControl.value));
            });
        }
        benchmarkMethodButtons.forEach(button => {
            button.addEventListener("click", function() {
                if (document.getElementById("runTestBtn").disabled || benchmarkMethodControl.value === button.dataset.method) {
                    return;
                }
                benchmarkMethodControl.value = button.dataset.method;
                benchmarkMethodControl.dispatchEvent(new Event("change", {
                    bubbles: true
                }));
            });
        });
        benchmarkMethodControl.addEventListener("change", syncBenchmarkMethodButtons);
        syncBenchmarkMethodButtons();
    </script>
    <script src="assets/js/benchmark_metrics.js?v=<?= filemtime(__DIR__ . '/assets/js/benchmark_metrics.js') ?>"></script>
</body>
</html>