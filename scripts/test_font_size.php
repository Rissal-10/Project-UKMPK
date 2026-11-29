<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Support\RichHtmlSanitizer;

$tests = [
    '<p><span style="font-size: 11px;">kecil</span></p>',
    '<p><span style="font-size: 11px">kecil</span></p>',
    '<p><span style="font-size: 12px; color: rgb(107, 114, 128);">cap</span></p>',
    '<p style="font-size: 11px;">para</p>',
    '<p><span style="font-size: 16px;">normal</span></p>',
];

foreach ($tests as $t) {
    echo "IN:  $t\nOUT: " . RichHtmlSanitizer::clean($t) . "\n\n";
}
