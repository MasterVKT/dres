<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ForumCategoryModel;
use App\Models\ForumPostModel;
use App\Models\ForumTopicModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Back-office forum moderation and category management.
 */
class Forum extends BaseController
{
    /**
     * Display moderation workspace.
     */
    public function index()
    {
        $categoryModel = new ForumCategoryModel();
        $topicModel    = new ForumTopicModel();
        $postModel     = new ForumPostModel();
        $filters       = [
            'category_id' => (string) $this->request->getGet('category_id'),
            'status'      => (string) $this->request->getGet('status'),
            'author'      => (string) $this->request->getGet('author'),
            'date_from'   => (string) $this->request->getGet('date_from'),
            'date_to'     => (string) $this->request->getGet('date_to'),
            'topic_id'    => (string) $this->request->getGet('topic_id'),
            'post_status' => (string) $this->request->getGet('post_status'),
            'post_author' => (string) $this->request->getGet('post_author'),
        ];

        return view('admin/forum/index', [
            'title' => lang('App.AdminForum.title'),
            'categories' => $categoryModel->getAdminListWithStats(),
            'topics' => $topicModel->getAdminTopics($filters),
            'posts' => $postModel->getAdminPosts([
                'category_id' => $filters['category_id'],
                'topic_id' => $filters['topic_id'],
                'status' => $filters['post_status'],
                'author' => $filters['post_author'],
            ]),
            'filters' => $filters,
            'visible_topics_count' => $topicModel->countVisibleTopics(),
            'hidden_topics_count' => $topicModel->countByStatus('hidden'),
            'hidden_posts_count' => $postModel->countByStatus('hidden'),
        ]);
    }

    /**
     * Display category list and create a new category.
     */
    public function categories()
    {
        $model = new ForumCategoryModel();

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'name' => 'required|min_length[3]|max_length[100]',
                'description' => 'permit_empty|max_length[1500]',
                'sort_order' => 'permit_empty|integer',
            ];
            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
            }

            $name = trim((string) $this->request->getPost('name'));
            $model->insert([
                'name' => $name,
                'slug' => $this->generateUniqueSlug($name),
                'description' => trim((string) $this->request->getPost('description')) ?: null,
                'sort_order' => (int) ($this->request->getPost('sort_order') ?: 0),
                'is_active' => (int) ($this->request->getPost('is_active') ? 1 : 0),
            ]);

            return redirect()->to(base_url('admin/forum/categories'))->with('success', lang('App.AdminForum.messages.category_created'));
        }

        return view('admin/forum/categories', [
            'title' => lang('App.AdminForum.categories_title'),
            'categories' => $model->getAdminListWithStats(),
        ]);
    }

    /**
     * Edit one category.
     */
    public function editCategory(int $id)
    {
        $model = new ForumCategoryModel();
        $category = $model->find($id);
        if (! is_array($category)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'name' => 'required|min_length[3]|max_length[100]',
                'description' => 'permit_empty|max_length[1500]',
                'sort_order' => 'permit_empty|integer',
            ];
            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
            }

            $name = trim((string) $this->request->getPost('name'));
            $slugInput = trim((string) $this->request->getPost('slug'));
            $model->update($id, [
                'name' => $name,
                'slug' => $this->generateUniqueSlug($slugInput !== '' ? $slugInput : $name, $id),
                'description' => trim((string) $this->request->getPost('description')) ?: null,
                'sort_order' => (int) ($this->request->getPost('sort_order') ?: 0),
                'is_active' => (int) ($this->request->getPost('is_active') ? 1 : 0),
            ]);

            return redirect()->to(base_url('admin/forum/categories'))->with('success', lang('App.AdminForum.messages.category_updated'));
        }

        return view('admin/forum/edit_category', [
            'title' => lang('App.AdminForum.category_edit_title'),
            'category' => $category,
        ]);
    }

    /**
     * Toggle category activation.
     */
    public function toggleCategory(int $id): RedirectResponse
    {
        $model = new ForumCategoryModel();
        $category = $model->find($id);
        if (! is_array($category)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->update($id, ['is_active' => empty($category['is_active']) ? 1 : 0]);

        return redirect()->back()->with('success', lang('App.AdminForum.messages.category_toggled'));
    }

    /**
     * Update topic moderation status.
     */
    public function updateTopicStatus(int $id): RedirectResponse
    {
        $topicModel = new ForumTopicModel();
        $topic = $topicModel->find($id);
        if (! is_array($topic)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['visible', 'hidden', 'locked'], true)) {
            return redirect()->back()->with('error', lang('App.AdminForum.messages.invalid_status'));
        }

        $topicModel->update($id, [
            'status' => $status,
            'moderated_by' => (int) (session()->get('user_id') ?? 0),
            'moderated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', lang('App.AdminForum.messages.topic_status_updated'));
    }

    /**
     * Toggle topic pin state.
     */
    public function pinTopic(int $id): RedirectResponse
    {
        $topicModel = new ForumTopicModel();
        $topic = $topicModel->find($id);
        if (! is_array($topic)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $topicModel->update($id, [
            'is_pinned' => empty($topic['is_pinned']) ? 1 : 0,
            'moderated_by' => (int) (session()->get('user_id') ?? 0),
            'moderated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', lang('App.AdminForum.messages.topic_pin_updated'));
    }

    /**
     * Update reply moderation status.
     */
    public function updatePostStatus(int $id): RedirectResponse
    {
        $postModel = new ForumPostModel();
        $topicModel = new ForumTopicModel();
        $post = $postModel->find($id);
        if (! is_array($post)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($postModel->isOpeningPost($id)) {
            return redirect()->back()->with('error', lang('App.AdminForum.messages.opening_post_protected'));
        }

        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['visible', 'hidden'], true)) {
            return redirect()->back()->with('error', lang('App.AdminForum.messages.invalid_status'));
        }

        $postModel->update($id, [
            'status' => $status,
            'moderated_by' => (int) (session()->get('user_id') ?? 0),
            'moderated_at' => date('Y-m-d H:i:s'),
        ]);
        $topicModel->syncVisibleReplyCount((int) $post['topic_id']);

        return redirect()->back()->with('success', lang('App.AdminForum.messages.post_status_updated'));
    }

    /**
     * Generate a unique category slug.
     */
    private function generateUniqueSlug(string $value, ?int $ignoreId = null): string
    {
        helper('text');

        $model = new ForumCategoryModel();
        $base = url_title($value, '-', true);
        $slug = $base !== '' ? $base : 'categorie-forum';
        $suffix = 1;

        while (true) {
            $existing = $model->where('slug', $slug)->first();
            if (! is_array($existing) || ($ignoreId !== null && (int) $existing['id'] === $ignoreId)) {
                return $slug;
            }

            $slug = $base . '-' . $suffix;
            $suffix++;
        }
    }
}
