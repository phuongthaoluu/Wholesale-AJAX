<?php
    require_once __DIR__ . '/../auth/api_auth_check.php';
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

    if (mb_strlen($productName) > 255) {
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

    // 99999999.99 is the largest value of DECIMAL(10, 2)
    if ($price === null || !is_numeric($price) || (float) $price < 0 || (float) $price > 99999999.99) {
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

        // The product and its change_log row must be saved together
        $pdo->beginTransaction();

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

            // version always changes, so 0 rows means the product does not exist
            if ($stmt->rowCount() === 0) {
                $pdo->rollBack();
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Product not found.'
                ]);
                exit;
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

        // New event => waiting Long Polling requests will see it
        $logStmt = $pdo->prepare("
            INSERT INTO change_log (product_id)
            VALUES (:product_id)
        ");
        $logStmt->execute([':product_id' => $productId]);

        $pdo->commit();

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
        // Undo everything if one of the queries failed
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Database error.'
        ]);
    }
?>
