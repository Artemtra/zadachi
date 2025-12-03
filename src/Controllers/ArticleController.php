<?php

namespace App\Controllers;

use App\Models\Article;
use App\Views\ArticleView;

class ArticleController
{
    public Article $article;
    public ArticleView $articleView;
    public function __construct(Article $article, ArticleView $articleView)
    {
        $this->article = $article;
        $this->articleView = $articleView;
    }

}





