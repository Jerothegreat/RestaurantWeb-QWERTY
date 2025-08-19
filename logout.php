<?php

$db_name = 'mysql:host=localhost;dbname=signuptrial';
$user_name = 'root';
$user_password = '';

$conn = new PDO($db_name, $user_name, $user_password);

session_start();
session_unset();
session_destroy();

header('location:./loginform/loginform.php');

?>