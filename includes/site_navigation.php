
<?php
function renderSiteHeader($basePath = "")
{
?>
    <header class="workspace-header">
        <button type="button" class="sidebar-toggle" id="sidebarToggle"
            aria-label="Toggle sidebar" aria-controls="workspaceSidebar" aria-expanded="true">
            <svg viewBox="0 0 24 24">
                <path d="M4 6H20M4 12H20M4 18H20"/>
            </svg>
        </button>
        <a href="<?= $basePath ?>products.php" class="workspace-brand">
            <img src="<?= $basePath ?>assets/images/logo.svg" alt="BellaSally Wholesale">
        </a>
        <div class="workspace-account">
            <span class="account-avatar">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21C4 12 20 12 20 21"/>
                </svg>
            </span>
            <span class="account-name"><?= htmlspecialchars($_SESSION["username"] ?? "Admin", ENT_QUOTES, "UTF-8") ?></span>
        </div>
    </header>
<?php
}
function renderSiteSidebar($activePage, $basePath = "")
{
    $navigation = [
        "products" => [
            "label" => "Products",
            "href" => "products.php",
            "icon" => '<path d="M4 8H20L21 21H3L4 8Z"/><path d="M8 9V6A4 4 0 0 1 16 6V9"/>'
        ],
        "inventory" => [
            "label" => "Inventory",
            "href" => "categories/index.php",
            "icon" => '<path d="M3 7L12 2L21 7V17L12 22L3 17Z"/><path d="M3 7L12 12L21 7M12 12V22M7.5 4.5L16.5 9.5"/>'
        ],
        "benchmark" => [
            "label" => "Benchmark",
            "href" => "benchmark.php",
            "icon" => '<path d="M3 3V21H21M8 17V12M13 17V8M18 17V4"/>'
        ]
    ];
?>
    <aside class="workspace-sidebar" id="workspaceSidebar">
        <div class="sidebar-inner">
            <p class="sidebar-heading">WORKSPACE</p>
            <nav class="sidebar-nav" aria-label="Main navigation">
                <?php foreach ($navigation as $key => $item): ?>
                    <a href="<?= $basePath . $item["href"] ?>"
                        class="sidebar-link<?= $activePage === $key ? " active" : "" ?>"
                        title="<?= $item["label"] ?>"
                        aria-label="<?= $item["label"] ?>"
                        <?= $activePage === $key ? 'aria-current="page"' : "" ?>>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><?= $item["icon"] ?></svg>
                        <span class="sidebar-label"><?= $item["label"] ?></span>
                        <svg class="sidebar-arrow" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M9 5L16 12L9 19"/>
                        </svg>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-bottom">
                <a href="<?= $basePath ?>logout.php" class="sidebar-link sidebar-logout"
                    title="Logout" aria-label="Logout">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 17L15 12L10 7M15 12H3M13 3H20V21H13"/>
                    </svg>
                    <span class="sidebar-label">Logout</span>
                </a>
            </div>
        </div>
    </aside>
    <button type="button" class="sidebar-overlay" id="sidebarOverlay" aria-label="Close sidebar"></button>
<?php
}
?>