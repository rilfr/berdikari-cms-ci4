<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;

class ArticleController extends BaseController
{
    protected ArticleModel $model;

    public function __construct()
    {
        $this->model = new ArticleModel();
        helper(['form', 'url', 'filesystem']);
    }

    // -------------------------------------------------------------------------
    // INDEX — list all articles
    // -------------------------------------------------------------------------
    public function index(): string
    {
        $search   = $this->request->getGet('q');
        $category = $this->request->getGet('kategori');
        $status   = $this->request->getGet('status');

        $builder = $this->model->orderBy('created_at', 'DESC');

        if ($search) {
            $builder->like('title', $search);
        }
        if ($category) {
            $builder->where('category', $category);
        }
        if ($status) {
            $builder->where('status', $status);
        }

        $articles = $builder->paginate(10, 'default');

        return view('admin/articles/index', [
            'articles' => $articles,
            'pager'    => $this->model->pager,
            'search'   => $search,
            'category' => $category,
            'status'   => $status,
        ]);
    }

    // -------------------------------------------------------------------------
    // CREATE — show form
    // -------------------------------------------------------------------------
    public function create(): string
    {
        return view('admin/articles/form', [
            'article'   => null,
            'formAction'=> '/admin/artikel/simpan',
            'pageTitle' => 'Buat Artikel Baru',
        ]);
    }

    // -------------------------------------------------------------------------
    // STORE — save new article
    // -------------------------------------------------------------------------
    public function store()
    {
        $rules = [
            'title'    => 'required|min_length[5]|max_length[255]',
            'content'  => 'required|min_length[10]',
            'category' => 'required|in_list[Inspirasi,Tips,Berita,Proyek]',
            'status'   => 'required|in_list[draft,published]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title'    => $this->request->getPost('title'),
            'slug'     => $this->model->generateSlug($this->request->getPost('title')),
            'excerpt'  => $this->request->getPost('excerpt'),
            'content'  => $this->request->getPost('content'),
            'category' => $this->request->getPost('category'),
            'status'   => $this->request->getPost('status'),
            'author'   => $this->request->getPost('author') ?: 'Berdikari Konstruksi',
        ];

        // Handle cover image upload
        $coverImage = $this->request->getFile('cover_image');
        if ($coverImage && $coverImage->isValid() && ! $coverImage->hasMoved()) {
            $newName = $coverImage->getRandomName();
            $coverImage->move(FCPATH . 'uploads/articles', $newName);
            $data['cover_image'] = $newName;
        }

        // Set published_at if publishing now
        if ($data['status'] === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        $this->model->insert($data);

        return redirect()->to('/admin/artikel')
                         ->with('success', 'Artikel berhasil dibuat!');
    }

    // -------------------------------------------------------------------------
    // EDIT — show form prefilled
    // -------------------------------------------------------------------------
    public function edit(int $id): string
    {
        $article = $this->model->find($id);
        if (! $article) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Artikel tidak ditemukan.");
        }

        return view('admin/articles/form', [
            'article'    => $article,
            'formAction' => '/admin/artikel/update/' . $id,
            'pageTitle'  => 'Edit Artikel',
        ]);
    }

    // -------------------------------------------------------------------------
    // UPDATE — save edits
    // -------------------------------------------------------------------------
    public function update(int $id)
    {
        $article = $this->model->find($id);
        if (! $article) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Artikel tidak ditemukan.");
        }

        $rules = [
            'title'    => 'required|min_length[5]|max_length[255]',
            'content'  => 'required|min_length[10]',
            'category' => 'required|in_list[Inspirasi,Tips,Berita,Proyek]',
            'status'   => 'required|in_list[draft,published]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title'    => $this->request->getPost('title'),
            'slug'     => $this->model->generateSlug($this->request->getPost('title'), $id),
            'excerpt'  => $this->request->getPost('excerpt'),
            'content'  => $this->request->getPost('content'),
            'category' => $this->request->getPost('category'),
            'status'   => $this->request->getPost('status'),
            'author'   => $this->request->getPost('author') ?: 'Berdikari Konstruksi',
        ];

        // Handle new cover image
        $coverImage = $this->request->getFile('cover_image');
        if ($coverImage && $coverImage->isValid() && ! $coverImage->hasMoved()) {
            // Delete old image if exists and not a seeder/asset image
            if ($article['cover_image'] && strpos($article['cover_image'], '.') !== false) {
                $oldPath = FCPATH . 'uploads/articles/' . $article['cover_image'];
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $newName = $coverImage->getRandomName();
            $coverImage->move(FCPATH . 'uploads/articles', $newName);
            $data['cover_image'] = $newName;
        }

        // Set published_at only if transitioning to published and not already set
        if ($data['status'] === 'published' && empty($article['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        $this->model->update($id, $data);

        return redirect()->to('/admin/artikel')
                         ->with('success', 'Artikel berhasil diperbarui!');
    }

    // -------------------------------------------------------------------------
    // DESTROY — delete article
    // -------------------------------------------------------------------------
    public function destroy(int $id)
    {
        $article = $this->model->find($id);
        if (! $article) {
            return redirect()->back()->with('error', 'Artikel tidak ditemukan.');
        }

        // Delete cover image file if uploaded (not original asset)
        if ($article['cover_image']) {
            $path = FCPATH . 'uploads/articles/' . $article['cover_image'];
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        $this->model->delete($id);

        return redirect()->to('/admin/artikel')
                         ->with('success', 'Artikel berhasil dihapus.');
    }

    // -------------------------------------------------------------------------
    // UPLOAD IMAGE — for rich-text editor (returns JSON)
    // -------------------------------------------------------------------------
    public function uploadImage()
    {
        $image = $this->request->getFile('image');

        if (! $image || ! $image->isValid()) {
            return $this->response->setJSON(['error' => 'Upload gagal.']);
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (! in_array($image->getMimeType(), $allowed)) {
            return $this->response->setJSON(['error' => 'Format tidak didukung.']);
        }

        $newName = $image->getRandomName();
        $image->move(FCPATH . 'uploads/articles', $newName);

        return $this->response->setJSON([
            'location' => base_url('uploads/articles/' . $newName),
        ]);
    }
}
