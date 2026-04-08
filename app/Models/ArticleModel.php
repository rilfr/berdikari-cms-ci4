<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'title', 'slug', 'excerpt', 'content',
        'cover_image', 'category', 'status',
        'author', 'published_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'title'   => 'required|min_length[5]|max_length[255]',
        'content' => 'required|min_length[10]',
        'category'=> 'required|in_list[Inspirasi,Tips,Berita,Proyek]',
        'status'  => 'required|in_list[draft,published]',
    ];

    protected $validationMessages = [
        'title' => [
            'required'   => 'Judul artikel wajib diisi.',
            'min_length' => 'Judul minimal 5 karakter.',
        ],
        'content' => [
            'required'   => 'Isi artikel wajib diisi.',
            'min_length' => 'Isi artikel minimal 10 karakter.',
        ],
    ];

    // -------------------------------------------------------------------------
    // Public queries
    // -------------------------------------------------------------------------

    /**
     * Get all published articles, newest first.
     */
    public function getPublished(int $limit = 0, int $offset = 0): array
    {
        return $this->where('status', 'published')
                    ->orderBy('published_at', 'DESC')
                    ->findAll($limit, $offset);
    }

    /**
     * Count published articles (optionally filtered by category).
     */
    public function countPublished(?string $category = null): int
    {
        $builder = $this->where('status', 'published');
        if ($category) {
            $builder->where('category', $category);
        }
        return $builder->countAllResults();
    }

    /**
     * Get published articles with optional category filter and pagination.
     */
    public function getPublishedPaginated(int $perPage = 9, ?string $category = null)
    {
        $builder = $this->where('status', 'published');
        if ($category) {
            $builder->where('category', $category);
        }
        return $builder->orderBy('published_at', 'DESC')
                       ->paginate($perPage, 'default');
    }

    /**
     * Find a published article by slug.
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)
                    ->where('status', 'published')
                    ->first();
    }

    /**
     * Get related articles (same category, different id).
     */
    public function getRelated(int $id, string $category, int $limit = 3): array
    {
        return $this->where('status', 'published')
                    ->where('category', $category)
                    ->where('id !=', $id)
                    ->orderBy('published_at', 'DESC')
                    ->findAll($limit);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Generate a unique slug from a title.
     */
    public function generateSlug(string $title, ?int $excludeId = null): string
    {
        helper('url');
        $base = url_title($title, '-', true);
        $slug = $base;
        $i    = 1;

        while (true) {
            $builder = $this->where('slug', $slug);
            if ($excludeId) {
                $builder->where('id !=', $excludeId);
            }
            if ($builder->countAllResults() === 0) {
                break;
            }
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
