<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "signuptrial";
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT COUNT(*) as count FROM reservation_tb";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
echo json_encode($row);

mysqli_close($conn);
?>
