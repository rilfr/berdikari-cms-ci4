<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class NewsroomController extends BaseController
{
    protected ArticleModel $model;

    public function __construct()
    {
        $this->model = new ArticleModel();
    }

    /**
     * Newsroom listing with optional category filter & pagination.
     */
    public function index(): string
    {
        $category = $this->request->getGet('kategori');
        $articles = $this->model->getPublishedPaginated(9, $category);
        $pager    = $this->model->pager;

        return view('public/newsroom', [
            'articles'        => $articles,
            'pager'           => $pager,
            'activeCategory'  => $category,
            'totalArticles'   => $this->model->countPublished($category),
        ]);
    }

    /**
     * Filter by category via friendly URL.
     */
    public function category(string $category): string
    {
        $categoryMap = [
            'inspirasi' => 'Inspirasi',
            'tips'      => 'Tips',
            'berita'    => 'Berita',
            'proyek'    => 'Proyek',
        ];

        $cat      = $categoryMap[$category] ?? null;
        $articles = $this->model->getPublishedPaginated(9, $cat);
        $pager    = $this->model->pager;

        return view('public/newsroom', [
            'articles'       => $articles,
            'pager'          => $pager,
            'activeCategory' => $cat,
            'totalArticles'  => $this->model->countPublished($cat),
        ]);
    }

    /**
     * Single article page.
     */
    public function show(string $slug): string
    {
        $article = $this->model->getBySlug($slug);

        if (! $article) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Artikel tidak ditemukan: $slug");
        }

        $related = $this->model->getRelated($article['id'], $article['category'], 3);

        return view('public/article_detail', [
            'article' => $article,
            'related' => $related,
        ]);
    }
}
