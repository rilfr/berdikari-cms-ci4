<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        $model    = new ArticleModel();
        $articles = $model->getPublished(3); // Latest 3 for landing page newsroom section

        return view('public/landing_page', [
            'articles' => $articles,
        ]);
    }
}
