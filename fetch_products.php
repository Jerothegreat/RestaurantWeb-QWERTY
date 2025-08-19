<?php
$db_host = 'localhost';
$db_name = 'signuptrial';
$db_user = 'root';
$db_password = '';

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $conn = new PDO($dsn, $db_user, $db_password, $options);

    $sql = "SELECT * FROM products";
    $stmt = $conn->query($sql);

    $products = $stmt->fetchAll();

    header('Content-Type: application/json');
    echo json_encode($products);
    
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
