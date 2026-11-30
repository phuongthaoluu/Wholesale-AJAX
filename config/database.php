<<<<<<< HEAD
<?php 
$host = "localhost";
$dbname = "wholesale_ajax";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );
} catch (PDOException $e){
    error_log($e->getMessage());
    http_response_code(500);
    exit("Database connection failed.");
}
?>

=======
<?php
    $host = '127.0.0.1';
    $dbname = 'wholesale_ajax';
    $username = 'root';
    $password = '';

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    } catch (PDOException $e) {
        die('Database connection failed: ' . $e->getMessage());
    }
?>
>>>>>>> origin/main
