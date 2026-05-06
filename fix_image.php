<?php
$data = file_get_contents('https://loremflickr.com/400/300/transmission,car?lock=768');
file_put_contents(__DIR__ . '/uploads/img_768.jpg', $data);
echo 'Done. Size: ' . strlen($data);
