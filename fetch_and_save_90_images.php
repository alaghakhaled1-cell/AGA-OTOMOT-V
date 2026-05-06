<?php
set_time_limit(0);
require_once __DIR__ . '/config/db.php';
$db = getDB();

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$stmt = $db->query("SELECT id, name FROM products");
$options = [
    'http' => [
        'method' => "GET",
        'header' => "Accept-language: tr\r\nUser-Agent: Mozilla/5.0\r\n"
    ],
    'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
];
$context = stream_context_create($options);

$downloaded = 0;
while ($row = $stmt->fetch()) {
    $id = $row['id'];
    $name = mb_strtolower($row['name'], 'UTF-8');
    
    // Select accurate keyword based on part name
    $keyword = 'car,auto_parts';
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
    } elseif (strpos($name, 'rulman') !== false || strpos($name, 'porya') !== false || strpos($name, 'jant') !== false || strpos($name, 'lastik') !== false) {
        $keyword = 'car,tires'; 
    } elseif (strpos($name, 'tampon') !== false || strpos($name, 'çamurluk') !== false || strpos($name, 'kaput') !== false || strpos($name, 'ayna') !== false || strpos($name, 'ızgara') !== false) {
        $keyword = 'car,bumper';
    } elseif (strpos($name, 'debriyaj') !== false || strpos($name, 'şanzıman') !== false || strpos($name, 'volant') !== false) {
        $keyword = 'car,transmission'; 
    } elseif (strpos($name, 'egzos') !== false || strpos($name, 'susturucu') !== false || strpos($name, 'katalitik') !== false) {
        $keyword = 'car,exhaust';
    } elseif (strpos($name, 'radyatör') !== false || strpos($name, 'klima') !== false || strpos($name, 'devirdaim') !== false || strpos($name, 'su pompası') !== false) {
        $keyword = 'car,radiator';
    } elseif (strpos($name, 'turbo') !== false) {
        $keyword = 'car,turbocharger'; 
    } elseif (strpos($name, 'silecek') !== false || strpos($name, 'cam') !== false) {
        $keyword = 'car,windshield'; 
    } elseif (strpos($name, 'buji') !== false || strpos($name, 'ateşleme') !== false || strpos($name, 'bobin') !== false) {
        $keyword = 'car,spark_plug';
    } elseif (strpos($name, 'direksiyon') !== false) {
        $keyword = 'car,steering'; 
    } elseif (strpos($name, 'sensör') !== false || strpos($name, 'müşür') !== false || strpos($name, 'elektronik') !== false || strpos($name, 'beyin') !== false) {
        $keyword = 'car,electronics'; 
    } elseif (strpos($name, 'triger') !== false || strpos($name, 'kayış') !== false || strpos($name, 'motor') !== false || strpos($name, 'piston') !== false || strpos($name, 'valf') !== false) {
        $keyword = 'car,engine'; 
    }

    $random = rand(1000, 9999);
    $url = "https://loremflickr.com/400/300/{$keyword}?lock={$id}{$random}";
    
    $filename = "img_{$id}.jpg";
    $path = $uploadDir . $filename;
    
    $imageData = @file_get_contents($url, false, $context);
    if ($imageData && strlen($imageData) > 1000) {
        file_put_contents($path, $imageData);
        // update db
        $updateStmt = $db->prepare("UPDATE products SET image = :img WHERE id = :id");
        $updateStmt->execute([':img' => $filename, ':id' => $id]);
        $downloaded++;
    }
}

echo "Successfully downloaded and saved $downloaded images.";
