<?php
require_once __DIR__ . '/config/db.php';
$db = getDB();

$sqlContent = file_get_contents('C:\Users\alagh\proje2026.3\aga_otomotiv\massive_products.sql');

// Extract the INSERT statement
// The string starts with "INSERT INTO products" and ends with ";"
$startPos = strpos($sqlContent, 'INSERT INTO products');
if ($startPos !== false) {
    $endPos = strpos($sqlContent, ';', $startPos);
    if ($endPos !== false) {
        $insertSql = substr($sqlContent, $startPos, $endPos - $startPos + 1);
        
        $db->exec("SET FOREIGN_KEY_CHECKS = 0;");
        $db->exec("TRUNCATE TABLE products");
        $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
        $db->exec($insertSql);
        echo "Products re-imported successfully with perfect UTF-8 encoding.";
    } else {
        echo "Error: End of INSERT not found.";
    }
} else {
    echo "Error: INSERT statement not found.";
}
