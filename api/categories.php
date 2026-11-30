<?php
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

            $stmt = $pdo->prepare("
                INSERT INTO categories (category_name)
                VALUES (:category_name)
            ");

            $stmt->execute([
                ':category_name' => $categoryName
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Category added successfully.',
                'data' => [
                    'category_id' => $pdo->lastInsertId(),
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

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Database error.'
        ]);

    }
?>