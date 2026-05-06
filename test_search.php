<?php
$ctx = stream_context_create(['http'=>['header'=>'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)']]);
$html = @file_get_contents('https://www.almanparcadeposu.com/arama?q=' . urlencode('Fren Balatası'), false, $ctx);

if ($html) {
    preg_match('/<img[^>]+(?:src|data-src)=[\'"]([^\'"]+(?:\.jpg|\.jpeg|\.webp|\.png))[\'"]/i', $html, $m);
    if (!empty($m[1])) {
        $src = $m[1];
        if (strpos($src, 'http') === false) {
            $src = 'https://www.almanparcadeposu.com' . (strpos($src, '/') === 0 ? '' : '/') . $src;
        }
        echo "Found: " . $src;
    } else {
        echo "Regex matched nothing.";
    }
} else {
    echo "Failed to load page.";
}
