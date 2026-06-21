<?php
require_once dirname(__DIR__) . '/includes/db.php';
$conn = db_mysqli();

$sql = "SELECT COUNT(*) as count FROM reservation_tb";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
echo json_encode($row);

mysqli_close($conn);
?>
