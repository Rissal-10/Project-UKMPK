<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Support\ArticleContentFormatter;
use App\Support\RichHtmlSanitizer;

$samples = [
    '<p>Halo <strong>dunia</strong></p>',
    "Baris biasa\n\nDua paragraf",
    '<p>Test <span style="font-size: 18px;">besar</span></p>',
    '<p><img src="http://localhost/storage/articles/content/test.jpg"></p>',
    '<p><img src="/storage/articles/content/test.jpg"></p>',
];

foreach ($samples as $s) {
    echo "INPUT: $s\n";
    echo 'clean: [' . RichHtmlSanitizer::clean($s) . "]\n";
    echo 'toHtml: [' . ArticleContentFormatter::toHtml($s) . "]\n\n";
}
