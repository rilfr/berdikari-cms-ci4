<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $model = new ArticleModel();

        $stats = [
            'total'     => $model->countAllResults(),
            'published' => $model->where('status', 'published')->countAllResults(),
            'draft'     => $model->where('status', 'draft')->countAllResults(),
        ];

        // Category breakdown
        $categories = ['Inspirasi', 'Tips', 'Berita', 'Proyek'];
        $catStats   = [];
        foreach ($categories as $cat) {
            $catStats[$cat] = (new ArticleModel())->where('category', $cat)->countAllResults();
        }

        $recent = (new ArticleModel())->orderBy('created_at', 'DESC')->findAll(5);

        return view('admin/dashboard', [
            'stats'    => $stats,
            'catStats' => $catStats,
            'recent'   => $recent,
        ]);
    }
}
