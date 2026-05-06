<?php
require_once __DIR__ . '/config/db.php';
$db = getDB();

$options = [
    'http' => [
        'method' => "GET",
        'header' => "Accept-language: tr\r\n" .
                    "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
    ]
];
$context = stream_context_create($options);

$html = @file_get_contents('https://www.almanparcadeposu.com/bmw-yedek-parca', false, $context);
$html .= @file_get_contents('https://www.almanparcadeposu.com/mercedes-yedek-parca', false, $context);

preg_match_all('/<img[^>]+(?:src|data-src)=[\'"]([^\'"]+(?:\.jpg|\.jpeg|\.webp|\.png))[\'"]/i', $html, $matches);

$images = [];
foreach ($matches[1] as $src) {
    if (strpos($src, 'http') === false) {
        $src = 'https://www.almanparcadeposu.com' . (strpos($src, '/') === 0 ? '' : '/') . $src;
    }
    if (strpos($src, 'logo') === false && strpos($src, 'icon') === false && strpos($src, 'svg') === false && strpos($src, 'banner') === false) {
        // limit URL length to 255 to prevent DB error
        if (strlen($src) <= 255) {
            $images[] = $src;
        }
    }
}
$images = array_unique($images);
$images = array_values($images);

if (count($images) > 0) {
    $stmt = $db->query("SELECT DISTINCT image FROM products");
    $dbImages = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $updateStmt = $db->prepare("UPDATE products SET image = :new_image WHERE image = :old_image");
    
    $countReplaced = 0;
    foreach ($dbImages as $i => $oldImage) {
        $newImage = $images[$i % count($images)];
        $updateStmt->execute([':new_image' => $newImage, ':old_image' => $oldImage]);
        $countReplaced++;
    }
    
    echo "Assigned " . count($images) . " scraped images to $countReplaced unique generic image names.";
} else {
    echo "No images found.";
}
