<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Database\RawSql;

/**
 * Public news listing and detail.
 */
class News extends BaseController
{
    public function index()
    {
        $model = new NewsModel();
        $news  = $model->where(new RawSql('published_at IS NOT NULL'))->orderBy('published_at', 'DESC')->paginate(9);
        $pager = $model->pager;
        return view('news/index', ['news' => $news, 'pager' => $pager]);
    }

    /**
     * Show single news by id or slug.
     */
    public function show(string $idOrSlug)
    {
        $model = new NewsModel();
        $item  = is_numeric($idOrSlug) ? $model->find((int) $idOrSlug) : $model->where('slug', $idOrSlug)->first();
        if (! $item || ! $item['published_at']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('news/show', ['item' => $item]);
    }
}
