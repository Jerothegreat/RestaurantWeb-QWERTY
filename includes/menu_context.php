<?php
require_once __DIR__ . '/db.php';

function get_menu_context(): string {
    try {
        $conn = db_connect();
        $stmt = $conn->query(
            "SELECT name, namejap, category, price, description, availability
             FROM products
             WHERE availability != 'Unavailable'"
        );
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return 'Menu currently unavailable.';
    }

    if (empty($rows)) {
        return 'Menu currently unavailable.';
    }

    $lines = ['MENU:'];
    foreach ($rows as $row) {
        $name  = $row['name'];
        $jap   = $row['namejap'] ? " ({$row['namejap']})" : '';
        $cat   = $row['category'];
        $price = '₱' . number_format((float) $row['price'], 0);
        $desc  = $row['description'] ?? '';
        $lines[] = "[{$cat}] {$name}{$jap} - {$price} - {$desc}";
    }

    return implode("\n", $lines);
}
