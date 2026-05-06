<?php
require_once __DIR__ . '/config/db.php';
$db = getDB();

try {
    $db->beginTransaction();
    $stmt = $db->query("SELECT id, name FROM products");
    $updateStmt = $db->prepare("UPDATE products SET image = :image WHERE id = :id");
    
    $count = 0;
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
            $keyword = 'car,headlight';
        } elseif (strpos($name, 'akü') !== false) {
            $keyword = 'car,battery';
        } elseif (strpos($name, 'rulman') !== false || strpos($name, 'porya') !== false) {
            $keyword = 'car,wheel';
        } elseif (strpos($name, 'tampon') !== false || strpos($name, 'çamurluk') !== false) {
            $keyword = 'car,bumper';
        } elseif (strpos($name, 'debriyaj') !== false || strpos($name, 'şanzıman') !== false || strpos($name, 'volant') !== false) {
            $keyword = 'car,gearbox';
        } elseif (strpos($name, 'egzos') !== false || strpos($name, 'susturucu') !== false) {
            $keyword = 'car,exhaust';
        } elseif (strpos($name, 'radyatör') !== false || strpos($name, 'klima') !== false || strpos($name, 'devirdaim') !== false) {
            $keyword = 'car,radiator';
        } elseif (strpos($name, 'turbo') !== false) {
            $keyword = 'car,turbo';
        } elseif (strpos($name, 'silecek') !== false) {
            $keyword = 'car,wiper';
        } elseif (strpos($name, 'buji') !== false || strpos($name, 'ateşleme') !== false || strpos($name, 'bobin') !== false) {
            $keyword = 'car,spark_plug';
        } elseif (strpos($name, 'direksiyon') !== false) {
            $keyword = 'steering_wheel';
        } elseif (strpos($name, 'sensör') !== false) {
            $keyword = 'sensor';
        }
        
        // Use lock parameter so that the random image is permanently fixed per product ID
        // and doesn't change on page reload! Plus, every ID gets a different image!
        $url = "https://loremflickr.com/400/300/{$keyword}?lock={$id}";
        
        $updateStmt->execute([':image' => $url, ':id' => $id]);
        $count++;
    }
    
    $db->commit();
    echo "Assigned unique LoremFlickr images to $count products.";
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo "Error: " . $e->getMessage();
}
