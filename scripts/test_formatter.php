<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Support\ArticleContentFormatter;

echo ArticleContentFormatter::toHtml("Kunjungi https://instagram.com/p/xxx sekarang.") . "\n\n";
echo ArticleContentFormatter::toHtml("Cek link\n\nhttps://www.youtube.com/watch?v=dQw4w9WgXcQ") . "\n\n";
echo ArticleContentFormatter::toHtml("https://www.youtube.com/watch?v=dQw4w9WgXcQ") . "\n";
