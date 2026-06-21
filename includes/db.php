<?php
require_once dirname(__DIR__) . '/config.php';

/**
 * Shared PDO connection. Honors DB_PORT and, when DB_SSL_CA is set (managed hosts
 * like Aiven require TLS), connects over SSL.
 */
function db_connect(): PDO {
    static $conn = null;
    if ($conn === null) {
        $dsn  = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
        if (DB_SSL_CA !== '') {
            $opts[PDO::MYSQL_ATTR_SSL_CA] = DB_SSL_CA;
            $opts[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }
        $conn = new PDO($dsn, DB_USER, DB_PASS, $opts);
    }
    return $conn;
}

/**
 * Shared mysqli connection (for the legacy mysqli-based pages). Same port + TLS
 * handling as db_connect() so it works against both local MySQL and Aiven.
 */
function db_mysqli(): mysqli {
    $conn = mysqli_init();
    if (DB_SSL_CA !== '') {
        $conn->ssl_set(null, null, DB_SSL_CA, null, null);
        $conn->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int) DB_PORT, null, MYSQLI_CLIENT_SSL);
    } else {
        $conn->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int) DB_PORT);
    }
    return $conn;
}
