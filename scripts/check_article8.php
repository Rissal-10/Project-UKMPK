<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Support\ArticleContentFormatter;
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$a = App\Models\Article::find(8);
echo $a->content . PHP_EOL . PHP_EOL;
echo ArticleContentFormatter::toHtml($a->content);
