<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\Article;
use App\Support\ArticleContentFormatter;
$article = Article::published()->first();
if (!$article) { echo "No article\n"; exit(1); }
echo "RAW (first 300 chars):\n".substr($article->content, 0, 300)."\n\n";
echo "FORMATTED (first 800 chars):\n".substr(ArticleContentFormatter::toHtml($article->content), 0, 800)."\n";
