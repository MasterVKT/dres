<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ForumCategoryModel;
use App\Models\ForumPostModel;
use App\Models\ForumTopicModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Closed forum: categories, topics, posts (login required).
 */
class Forum extends BaseController
{
    /**
     * Display active forum categories.
     */
    public function index()
    {
        $catModel = new ForumCategoryModel();

        return view('forum/index', [
            'title' => lang('App.Forum.index_title'),
            'categories' => $catModel->getActiveWithStats(),
        ]);
    }

    /**
     * Display one category and its visible topics.
     */
    public function category(int $id)
    {
        $catModel = new ForumCategoryModel();
        $topicModel = new ForumTopicModel();
        $cat = $catModel->find($id);
        if (! is_array($cat) || empty($cat['is_active'])) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('forum/category', [
            'title' => lang('App.Forum.category_title'),
            'category' => $cat,
            'topics' => $topicModel->getVisibleByCategory($id),
        ]);
    }

    /**
     * Display one visible topic and optionally create a reply.
     */
    public function topic(int $id)
    {
        $topicModel = new ForumTopicModel();
        $postModel = new ForumPostModel();
        $topic = $topicModel->getVisibleTopicDetail($id);
        if (! is_array($topic)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $topicModel->update($id, ['views' => ($topic['views'] ?? 0) + 1]);
        $posts = $postModel->getVisibleByTopic($id);
        if ($this->request->getMethod() === 'post' && session()->has('user_id')) {
            if (($topic['status'] ?? 'visible') === 'locked') {
                return redirect()->back()->with('error', lang('App.Forum.messages.topic_locked'));
            }

            $rules = ['content' => 'required|min_length[3]|max_length[5000]'];
            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
            }

            $postModel->insert([
                'topic_id'  => $id,
                'author_id' => session()->get('user_id'),
                'content'   => trim((string) $this->request->getPost('content')),
                'status'    => 'visible',
            ]);
            $topicModel->syncVisibleReplyCount($id);

            return redirect()->to(current_url())->with('success', lang('App.Forum.messages.reply_added'));
        }
        return view('forum/topic', [
            'title' => (string) ($topic['title'] ?? lang('App.Forum.topic_title')),
            'topic' => $topic,
            'posts' => $posts,
        ]);
    }

    /**
     * Display the new topic form.
     */
    public function newTopic()
    {
        $catModel = new ForumCategoryModel();
        return view('forum/new_topic', [
            'title' => lang('App.Forum.new_topic_title'),
            'categories' => $catModel->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    /**
     * Create a new topic and its opening post.
     */
    public function createTopic()
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'content' => 'required|min_length[3]|max_length[5000]',
            'category_id' => 'required|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $category = (new ForumCategoryModel())
            ->where('id', (int) $this->request->getPost('category_id'))
            ->where('is_active', 1)
            ->first();
        if (! is_array($category)) {
            return redirect()->back()->withInput()->with('error', lang('App.Forum.messages.invalid_category'));
        }

        $topicModel = new ForumTopicModel();
        $topicModel->insert([
            'category_id'   => (int) $this->request->getPost('category_id'),
            'title'        => trim((string) $this->request->getPost('title')),
            'author_id'    => $userId,
            'status'       => 'visible',
            'is_pinned'    => 0,
            'last_post_at' => date('Y-m-d H:i:s'),
        ]);
        $id = $topicModel->getInsertID();
        $postModel = new ForumPostModel();
        $postModel->insert([
            'topic_id' => $id,
            'author_id' => $userId,
            'content' => trim((string) $this->request->getPost('content')),
            'status' => 'visible',
        ]);
        $topicModel->syncVisibleReplyCount($id);

        return redirect()->to(base_url('dashboard/forum/topic/' . $id))->with('success', lang('App.Forum.messages.topic_created'));
    }
}
