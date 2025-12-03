<?php

use App\Controllers\ArticleController;
use App\Models\Article;
use App\Views\ArticleView;

require __DIR__ .'/vendor/autoload.php';
$article = new Article();
$articleView = new ArticleView();
$articleController = new ArticleController($article, $articleView);