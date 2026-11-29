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

    $productIdInput = $_POST['product_id'] ?? '';
    $productId = null;

    if ($productIdInput !== '') {
        $productId = filter_var($productIdInput, FILTER_VALIDATE_INT);

        if ($productId === false || $productId <= 0) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Invalid product ID.'
            ]);
            exit;
        }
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

        if ($productId !== null) {
            $stmt = $pdo->prepare("
                UPDATE products
                SET
                    category_id = :category_id,
                    product_name = :product_name,
                    price = :price,
                    stock_quantity = :stock_quantity,
                    version = version + 1
                WHERE product_id = :product_id
            ");

            $stmt->execute([
                ':category_id' => $categoryId,
                ':product_name' => $productName,
                ':price' => $price,
                ':stock_quantity' => $stockQuantity,
                ':product_id' => $productId
            ]);

            if ($stmt->rowCount() === 0) {
                $checkStmt = $pdo->prepare("
                    SELECT product_id
                    FROM products
                    WHERE product_id = :product_id
                ");
                $checkStmt->execute([':product_id' => $productId]);

                if (!$checkStmt->fetch()) {
                    http_response_code(404);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Product not found.'
                    ]);
                    exit;
                }
            }

            $message = 'Product updated successfully.';
            $statusCode = 200;
        } else {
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

            $productId = (int) $pdo->lastInsertId();

            $message = 'Product added successfully.';
            $statusCode = 201;
        }

        $resultStmt = $pdo->prepare("
            SELECT
                products.product_id,
                products.product_name,
                products.category_id,
                categories.category_name,
                products.price,
                products.stock_quantity,
                products.updated_at,
                products.version
            FROM products
            INNER JOIN categories
                ON products.category_id = categories.category_id
            WHERE products.product_id = :product_id
        ");

        $resultStmt->execute([
            ':product_id' => $productId
        ]);

        $product = $resultStmt->fetch();

        http_response_code($statusCode);

        echo json_encode([
            'success' => true,
            'message' => $message,
            'data' => $product
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error.'
        ]);
    }
?>
