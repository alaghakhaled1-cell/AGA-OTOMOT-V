<?php
require_once __DIR__ . '/config/db.php';
$db = getDB();

$images = [
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/587/bmw-3-serisi-e90-2004-2012-kapi-tutamagi-kaplamasi-arka-sol-siyah_min.jpg?revision=1756086763',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/426/bmw-e90-kapi-tutamagi-set-6-parca-bej_min.png?revision=1771588880',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/425/bmw-e90-kapi-tutamagi-set-6-parca-siyah_min.jpg?revision=1771588905',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/473/bmw-kadifeli-kapi-fitili-2_min.jpg?revision=1773098146',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/203/bmw-3-serisi-e90-camurluk-davlumbazi-on-arka-kisim-sol-oem-kalite-2005-11-ithal-51717059379_min.jpg?revision=1774793095',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/966/bmw-3-serisi-e90-camurluk-davlumbazi-on-e91-2005-11-on-kisim-sol-oem-kalite-ithal-51717059379_min.jpg?revision=1771916818',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/965/bmw-3-serisi-e90-camurluk-davlumbazi-on-e91-2005-11-on-kisim-sag-oem-kalite-ithal-51717059380_min.jpg?revision=1771916807',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/964/bmw-3-serisi-e90-camurluk-davlumbaz-kapagi-on-2006-11-sol-oem-kalite-ithal-51717143849_min.jpg?revision=1772698999',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/963/bmw-3-serisi-e90-camurluk-davlumbaz-kapagi-on-2006-11-sag-oem-kalite-ithal-51717143850_min.jpg?revision=1772699020',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/659/gkl-342882-bmw-3-serisi-e90-motor-alt-muhafaza-on-1-1_min.jpg?revision=1771324895',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/698/gkl-342882-bmw-3-serisi-e90-motor-alt-muhafaza-on-1_min.jpg?revision=1754593872',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/660/gkl-342882-bmw-3-serisi-e90-motor-alt-muhafaza-on-1-1_min.jpg?revision=1754593818',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/213/bmw-e90-panjur-ust-nikelaji-sol-ithal-51137117241_min.png?revision=1774801082',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/984/bmw-3-serisi-e90-panjur-sol-krom-siyah-2009-ithal-51137201967_min.jpg?revision=1771916994',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/982/bmw-3-serisi-e90-panjur-sol-krom-2005-08-ithal-51137120009_min.jpg?revision=1771917017',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/981/bmw-3-serisi-e90-panjur-sol-2005-08-ithal-51137120007_min.jpg?revision=1771917029',
    'https://www.almanparcadeposu.com/idea/qu/43/myassets/products/980/bmw-3-serisi-e90-panjur-sag-krom-siyah-2009-ithal-51137201968_min.jpg?revision=1771917039'
];

try {
    $db->beginTransaction();
    $stmt = $db->query("SELECT DISTINCT image FROM products WHERE image != 'default.jpg' OR image LIKE '%.jpg'");
    $dbImages = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $updateStmt = $db->prepare("UPDATE products SET image = :new_image WHERE image = :old_image");
    
    $countReplaced = 0;
    foreach ($dbImages as $i => $oldImage) {
        $newImage = $images[$i % count($images)];
        $updateStmt->execute([':new_image' => $newImage, ':old_image' => $oldImage]);
        $countReplaced++;
    }
    $db->commit();
    echo "Assigned " . count($images) . " scraped images to $countReplaced unique generic image names across 1260 products.";
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo "Error: " . $e->getMessage();
}
