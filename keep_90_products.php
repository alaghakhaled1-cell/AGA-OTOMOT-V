<?php
require_once __DIR__ . '/config/db.php';
$db = getDB();

try {
    $db->beginTransaction();

    $brands = ['BMW', 'Mercedes-Benz', 'Audi'];
    $idsToKeep = [];

    foreach ($brands as $brand) {
        $stmt = $db->prepare("SELECT id FROM products WHERE brand = ? ORDER BY RAND() LIMIT 30");
        $stmt->execute([$brand]);
        $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $idsToKeep = array_merge($idsToKeep, $ids);
    }

    if (!empty($idsToKeep)) {
        $placeholders = implode(',', array_fill(0, count($idsToKeep), '?'));
        $stmtDelete = $db->prepare("DELETE FROM products WHERE id NOT IN ($placeholders)");
        $stmtDelete->execute($idsToKeep);
        
        $deleted = $stmtDelete->rowCount();
        echo "Successfully kept " . count($idsToKeep) . " products (30 per brand) and deleted {$deleted} products.\n";
    }

    $db->commit();
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo "Error: " . $e->getMessage();
}
