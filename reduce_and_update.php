<?php
require_once __DIR__ . '/config/db.php';
$db = getDB();

try {
    $db->beginTransaction();

    // 1. Get all distinct brands
    $stmt = $db->query("SELECT DISTINCT brand FROM products");
    $brands = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $totalKept = 0;
    $totalDeleted = 0;

    foreach ($brands as $brand) {
        // Find 30 IDs to keep for this brand
        $stmtIds = $db->prepare("SELECT id FROM products WHERE brand = :brand ORDER BY id ASC LIMIT 30");
        $stmtIds->execute([':brand' => $brand]);
        $idsToKeep = $stmtIds->fetchAll(PDO::FETCH_COLUMN);
        
        $totalKept += count($idsToKeep);

        if (!empty($idsToKeep)) {
            // Delete others for this brand
            $placeholders = implode(',', array_fill(0, count($idsToKeep), '?'));
            
            $deleteSql = "DELETE FROM products WHERE brand = ? AND id NOT IN ($placeholders)";
            $stmtDelete = $db->prepare($deleteSql);
            
            $params = array_merge([$brand], $idsToKeep);
            $stmtDelete->execute($params);
            $totalDeleted += $stmtDelete->rowCount();
        }
    }

    // 2. Change images for the remaining products
    $stmt = $db->query("SELECT id, name FROM products");
    $updateStmt = $db->prepare("UPDATE products SET image = :image WHERE id = :id");
    
    $countImages = 0;
    while ($row = $stmt->fetch()) {
        $id = $row['id'];
        $name = mb_strtolower($row['name'], 'UTF-8');
        
        $keyword = 'car,engine';
        if (strpos($name, 'fren') !== false || strpos($name, 'balata') !== false) {
            $keyword = 'car,brakes';
        } elseif (strpos($name, 'yağ') !== false) {
            $keyword = 'car,oil';
        } elseif (strpos($name, 'filtre') !== false || strpos($name, 'polen') !== false) {
            $keyword = 'car,filter';
        } elseif (strpos($name, 'amortisör') !== false || strpos($name, 'süspansiyon') !== false || strpos($name, 'rot') !== false || strpos($name, 'salıncak') !== false) {
            $keyword = 'car,suspension';
        } elseif (strpos($name, 'far') !== false || strpos($name, 'stop') !== false || strpos($name, 'ampul') !== false) {
            $keyword = 'car,headlights'; 
        } elseif (strpos($name, 'akü') !== false || strpos($name, 'enerji') !== false) {
            $keyword = 'car,battery';
        } elseif (strpos($name, 'rulman') !== false || strpos($name, 'porya') !== false) {
            $keyword = 'car,wheels'; 
        } elseif (strpos($name, 'tampon') !== false || strpos($name, 'çamurluk') !== false) {
            $keyword = 'car,bumper';
        } elseif (strpos($name, 'debriyaj') !== false || strpos($name, 'şanzıman') !== false || strpos($name, 'volant') !== false) {
            $keyword = 'car,transmission'; 
        } elseif (strpos($name, 'egzos') !== false || strpos($name, 'susturucu') !== false) {
            $keyword = 'car,exhaust';
        } elseif (strpos($name, 'radyatör') !== false || strpos($name, 'klima') !== false || strpos($name, 'devirdaim') !== false) {
            $keyword = 'car,radiator';
        } elseif (strpos($name, 'turbo') !== false) {
            $keyword = 'car,turbocharger'; 
        } elseif (strpos($name, 'silecek') !== false) {
            $keyword = 'car,wipers'; 
        } elseif (strpos($name, 'buji') !== false || strpos($name, 'ateşleme') !== false || strpos($name, 'bobin') !== false) {
            $keyword = 'car,spark_plug';
        } elseif (strpos($name, 'direksiyon') !== false) {
            $keyword = 'steering'; 
        } elseif (strpos($name, 'sensör') !== false) {
            $keyword = 'sensors'; 
        }
        
        $random = rand(1000, 9999);
        $url = "https://loremflickr.com/400/300/{$keyword}?lock={$id}{$random}";
        
        $updateStmt->execute([':image' => $url, ':id' => $id]);
        $countImages++;
    }

    $db->commit();
    echo "Successfully generated new images and kept 30 products per brand. Deleted $totalDeleted products, kept so far $totalKept. Updated $countImages images.\n";
} catch (Exception $e) {
    $db->rollBack();
    echo "Error: " . $e->getMessage();
}
