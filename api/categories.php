<?php
    require_once __DIR__ . '/../auth/api_auth_check.php';
    require_once __DIR__ . '/../config/database.php';

    header('Content-Type: application/json; charset=utf-8');

    $method = $_SERVER['REQUEST_METHOD'];

    try {

        // Get all categories
        if ($method === 'GET') {

            $stmt = $pdo->query("
                SELECT category_id, category_name
                FROM categories
                ORDER BY category_id ASC
            ");

            $categories = $stmt->fetchAll();

            echo json_encode([
                'success' => true,
                'data' => $categories
            ]);

        }

        // Add a new category
        elseif ($method === 'POST') {

            $categoryName = trim($_POST['category_name'] ?? '');

            if ($categoryName === '') {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Category name is required.'
                ]);

                exit;
            }

            // category_name is VARCHAR(100)
            if (mb_strlen($categoryName) > 100) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Category name must not exceed 100 characters.'
                ]);

                exit;
            }

            // Do not allow two categories with the same name
            $checkStmt = $pdo->prepare("
                SELECT category_id
                FROM categories
                WHERE category_name = :category_name
            ");

            $checkStmt->execute([
                ':category_name' => $categoryName
            ]);

            if ($checkStmt->fetch()) {
                http_response_code(409);

                echo json_encode([
                    'success' => false,
                    'message' => 'Category already exists.'
                ]);

                exit;
            }

            $stmt = $pdo->prepare("
                INSERT INTO categories (category_name)
                VALUES (:category_name)
            ");

            $stmt->execute([
                ':category_name' => $categoryName
            ]);

            http_response_code(201);

            echo json_encode([
                'success' => true,
                'message' => 'Category added successfully.',
                'data' => [
                    'category_id' => (int) $pdo->lastInsertId(),
                    'category_name' => $categoryName
                ]
            ]);

        }

        else {

            http_response_code(405);

            echo json_encode([
                'success' => false,
                'message' => 'Method not allowed.'
            ]);

        }

    } catch (PDOException $e) {

        error_log($e->getMessage());
        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Database error.'
        ]);

    }
?>