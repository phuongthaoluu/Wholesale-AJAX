<?php
header("Content-Type: application/json; charset=utf-8");
require_once __DIR__ . "/../config/database.php";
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
?>