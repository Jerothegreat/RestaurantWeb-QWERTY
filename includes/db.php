<?php
require_once dirname(__DIR__) . '/config.php';

function db_connect(): PDO {
    static $conn = null;
    if ($conn === null) {
        $conn = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
    return $conn;
}
