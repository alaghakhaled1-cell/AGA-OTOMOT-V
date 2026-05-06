<?php
require_once __DIR__ . '/config/db.php';

$db = getDB();

try {
    $db->beginTransaction();
    
    $stmt = $db->query("SELECT id, name, brand, vehicle_type FROM products");
    $updateStmt = $db->prepare("UPDATE products SET name = :name, brand = :brand, vehicle_type = :vehicle_type WHERE id = :id");
    
    $count = 0;
    while ($row = $stmt->fetch()) {
        // Correct the double UTF-8 encoding
        // The data is actually UTF-8 bytes interpreted as latin1 and then re-encoded to UTF-8
        // We decode it to ISO-8859-1 (Latin1) bytes which are actually the original UTF-8 bytes
        
        // This is a direct fix avoiding mb_convert_encoding if it complains
        $fixEncoding = function($text) {
            if (empty($text)) return $text;
            // First, try to undo the damage: decode the UTF-8 representation back to Latin1 bytes
            // which are exactly the raw UTF-8 bytes it was originally.
            $raw = utf8_decode($text);
            return $raw;
        };
        
        $fixedName = $fixEncoding($row['name']);
        $fixedBrand = $fixEncoding($row['brand']);
        $fixedVehicle = $fixEncoding($row['vehicle_type']);
        
        // If it got empty or something, don't update
        if ($fixedName) {
            $updateStmt->execute([
                ':name' => $fixedName,
                ':brand' => $fixedBrand,
                ':vehicle_type' => $fixedVehicle,
                ':id' => $row['id']
            ]);
            $count++;
        }
    }
    
    $db->commit();
    echo "Fixed $count products successfully.";

} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo "Error: " . $e->getMessage();
}
