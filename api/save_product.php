<?php
    require_once __DIR__ . '/../config/database.php';

    header('Content-Type: application/json; charset=utf-8');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed.'
        ]);
        exit;
    }

    $productName = trim($_POST['product_name'] ?? '');
    $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
    $price = $_POST['price'] ?? null;
    $stockQuantity = filter_var($_POST['stock_quantity'] ?? null, FILTER_VALIDATE_INT);

    if ($productName === '') {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Product name is required.'
        ]);
        exit;
    }

    if (strlen($productName) > 255) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Product name must not exceed 255 characters.'
        ]);
        exit;
    }

    if ($categoryId === false || $categoryId === null || $categoryId <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Please select a valid category.'
        ]);
        exit;
    }

    if ($price === null || !is_numeric($price) || (float) $price < 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Price must be a valid non-negative number.'
        ]);
        exit;
    }

    if ($stockQuantity === false || $stockQuantity === null || $stockQuantity < 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Stock quantity must be a non-negative integer.'
        ]);
        exit;
    }

    $price = (float) $price;

    try {
        $categoryStmt = $pdo->prepare("
            SELECT category_id
            FROM categories
            WHERE category_id = :category_id
        ");

        $categoryStmt->execute([
            ':category_id' => $categoryId
        ]);

        if (!$categoryStmt->fetch()) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Selected category does not exist.'
            ]);
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO products (
                category_id,
                product_name,
                price,
                stock_quantity
            )
            VALUES (
                :category_id,
                :product_name,
                :price,
                :stock_quantity
            )
        ");

        $stmt->execute([
            ':category_id' => $categoryId,
            ':product_name' => $productName,
            ':price' => $price,
            ':stock_quantity' => $stockQuantity
        ]);

        http_response_code(201);

        echo json_encode([
            'success' => true,
            'message' => 'Product added successfully.',
            'data' => [
                'product_id' => (int) $pdo->lastInsertId(),
                'product_name' => $productName,
                'category_id' => $categoryId,
                'price' => $price,
                'stock_quantity' => $stockQuantity
            ]
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error.'
        ]);
    }

?>