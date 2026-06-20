<?php
require_once dirname(__DIR__) . '/includes/db.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$conn = db_connect();
$stmt = $conn->query("SELECT id, name, namejap, description, category, price, image, availability, is_best_seller FROM products");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
