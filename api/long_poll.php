<?php
require_once __DIR__ . '/../auth/api_auth_check.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

const WAIT_TIMEOUT = 25;   // maximum seconds one request is held
const CHECK_INTERVAL = 1;  // seconds between two database checks

function sendJson(int $statusCode, array $body): void
{
    http_response_code($statusCode);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJson(405, ['success' => false, 'message' => 'Method not allowed.']);
}

// The last version the browser already has
$sinceVersion = filter_var(
    $_GET['since_version'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 0]]
);

if ($sinceVersion === false) {
    sendJson(400, ['success' => false, 'message' => 'Invalid since_version.']);
}

// Make sure PHP does not stop the script while it is still waiting
set_time_limit(WAIT_TIMEOUT + 10);

try {
    $versionStmt = $pdo->prepare('SELECT COALESCE(MAX(event_id), 0) FROM change_log');
    $startTime = microtime(true);

    // Hold the request: check again and again until there is a change or time is up
    do {
        $versionStmt->execute();
        $latestVersion = (int) $versionStmt->fetchColumn();

        if ($latestVersion > $sinceVersion) {
            $range = [
                ':since_version' => $sinceVersion,
                ':latest_version' => $latestVersion
            ];

            // Each changed product is returned once, with its newest data
            $productStmt = $pdo->prepare('
                SELECT
                    p.product_id,
                    p.product_name,
                    p.category_id,
                    c.category_name,
                    p.price,
                    p.stock_quantity,
                    p.updated_at,
                    p.version
                FROM products p
                INNER JOIN categories c
                    ON p.category_id = c.category_id
                WHERE p.product_id IN (
                    SELECT product_id
                    FROM change_log
                    WHERE event_id > :since_version
                      AND event_id <= :latest_version
                )
                ORDER BY p.product_id
            ');
            $productStmt->execute($range);
            $products = $productStmt->fetchAll();

            // Time of the newest change, used to measure the delay in the browser
            $timeStmt = $pdo->prepare('
                SELECT UNIX_TIMESTAMP(MAX(changed_at))
                FROM change_log
                WHERE event_id > :since_version
                  AND event_id <= :latest_version
            ');
            $timeStmt->execute($range);
            $changedAtMs = (int) round((float) $timeStmt->fetchColumn() * 1000);

            sendJson(200, [
                'success' => true,
                'message' => 'New changes found.',
                'data' => [
                    'version' => $latestVersion,
                    'timeout' => false,
                    'changed_at_ms' => $changedAtMs,
                    'products' => $products
                ]
            ]);
        }

        sleep(CHECK_INTERVAL);
    } while (microtime(true) - $startTime < WAIT_TIMEOUT);

    // Nothing changed: answer anyway, the browser will send the next request
    sendJson(200, [
        'success' => true,
        'message' => 'No changes before timeout.',
        'data' => [
            'version' => $sinceVersion,
            'timeout' => true,
            'products' => []
        ]
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    sendJson(500, ['success' => false, 'message' => 'Database error.']);
}
