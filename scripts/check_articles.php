<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (App\Models\Article::all(['id', 'title', 'content']) as $a) {
    $has = stripos($a->content, '<img') !== false ? 'YES' : 'no';
    echo "#{$a->id} img={$has} " . substr($a->title, 0, 40) . PHP_EOL;
}
