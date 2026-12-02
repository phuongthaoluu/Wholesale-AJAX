<?php
require_once __DIR__ . '/../auth/api_auth_check.php';
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);

    exit;
}

$search = $_GET["search"] ?? "";

if (!is_string($search)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid search keyword."
    ]);

    exit;
}

$search = trim($search);

require_once __DIR__ . "/../config/database.php";

try {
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
        WHERE p.product_name LIKE :search
        ORDER BY p.product_id ASC
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(
        ":search",
        "%" . $search . "%",
        PDO::PARAM_STR
    );

    $stmt->execute();

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $products
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database error."
    ]);
}