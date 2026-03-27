<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="workspace-hero workspace-hero-admin mb-4 p-4 p-lg-5">
        <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-end">
            <div>
                <span class="workspace-chip mb-3"><?= lang('App.AdminForum.badge') ?></span>
                <h1 class="h2 fw-bold mb-2"><?= lang('App.AdminForum.title') ?></h1>
                <p class="mb-0 workspace-lead"><?= lang('App.AdminForum.subtitle') ?></p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('admin/forum/categories') ?>" class="btn btn-light workspace-cta"><?= lang('App.AdminForum.actions.manage_categories') ?></a>
                <a href="<?= base_url('admin') ?>" class="btn btn-outline-light workspace-cta"><?= lang('App.AdminForum.actions.back_dashboard') ?></a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.AdminForum.metrics.visible_topics') ?></p>
                <p class="metric-value mb-0"><?= (int) ($visible_topics_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-4">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.AdminForum.metrics.hidden_topics') ?></p>
                <p class="metric-value mb-0"><?= (int) ($hidden_topics_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-4">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.AdminForum.metrics.hidden_posts') ?></p>
                <p class="metric-value mb-0"><?= (int) ($hidden_posts_count ?? 0) ?></p>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.AdminForum.filters_title') ?></h2>
                <form method="get" action="<?= base_url('admin/forum') ?>" class="d-grid gap-3">
                    <div>
                        <label class="form-label" for="forum_filter_category"><?= lang('App.AdminForum.filters.category') ?></label>
                        <select id="forum_filter_category" name="category_id" class="form-select">
                            <option value=""><?= lang('App.AdminForum.filters.all') ?></option>
                            <?php foreach (($categories ?? []) as $category): ?>
                                <option value="<?= (int) ($category['id'] ?? 0) ?>" <?= ($filters['category_id'] ?? '') == ($category['id'] ?? '') ? 'selected' : '' ?>>
                                    <?= esc($category['name'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="forum_filter_status"><?= lang('App.AdminForum.filters.topic_status') ?></label>
                        <select id="forum_filter_status" name="status" class="form-select">
                            <option value=""><?= lang('App.AdminForum.filters.all') ?></option>
                            <option value="visible" <?= ($filters['status'] ?? '') === 'visible' ? 'selected' : '' ?>><?= lang('App.Forum.status.visible') ?></option>
                            <option value="hidden" <?= ($filters['status'] ?? '') === 'hidden' ? 'selected' : '' ?>><?= lang('App.Forum.status.hidden') ?></option>
                            <option value="locked" <?= ($filters['status'] ?? '') === 'locked' ? 'selected' : '' ?>><?= lang('App.Forum.status.locked') ?></option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="forum_filter_author"><?= lang('App.AdminForum.filters.author') ?></label>
                        <input id="forum_filter_author" type="text" name="author" class="form-control" value="<?= esc($filters['author'] ?? '') ?>">
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="forum_filter_from"><?= lang('App.AdminForum.filters.date_from') ?></label>
                            <input id="forum_filter_from" type="date" name="date_from" class="form-control" value="<?= esc($filters['date_from'] ?? '') ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="forum_filter_to"><?= lang('App.AdminForum.filters.date_to') ?></label>
                            <input id="forum_filter_to" type="date" name="date_to" class="form-control" value="<?= esc($filters['date_to'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="border-top pt-3">
                        <label class="form-label" for="forum_filter_post_status"><?= lang('App.AdminForum.filters.post_status') ?></label>
                        <select id="forum_filter_post_status" name="post_status" class="form-select mb-3">
                            <option value=""><?= lang('App.AdminForum.filters.all') ?></option>
                            <option value="visible" <?= ($filters['post_status'] ?? '') === 'visible' ? 'selected' : '' ?>><?= lang('App.Forum.status.visible') ?></option>
                            <option value="hidden" <?= ($filters['post_status'] ?? '') === 'hidden' ? 'selected' : '' ?>><?= lang('App.Forum.status.hidden') ?></option>
                        </select>
                        <label class="form-label" for="forum_filter_post_author"><?= lang('App.AdminForum.filters.post_author') ?></label>
                        <input id="forum_filter_post_author" type="text" name="post_author" class="form-control mb-3" value="<?= esc($filters['post_author'] ?? '') ?>">
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-success"><?= lang('App.Common.search') ?></button>
                        <a href="<?= base_url('admin/forum') ?>" class="btn btn-outline-secondary"><?= lang('App.Common.cancel') ?></a>
                    </div>
                </form>
            </article>
        </div>
        <div class="col-xl-8">
            <article class="workspace-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                    <h2 class="h5 mb-0"><?= lang('App.AdminForum.sections.topics') ?></h2>
                    <a href="<?= base_url('dashboard/forum/new') ?>" class="btn btn-outline-success btn-sm"><?= lang('App.Forum.actions.new_topic') ?></a>
                </div>
                <?php if (! empty($topics ?? [])): ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= lang('App.AdminForum.columns.topic') ?></th>
                                    <th><?= lang('App.AdminForum.columns.category') ?></th>
                                    <th><?= lang('App.AdminForum.columns.author') ?></th>
                                    <th><?= lang('App.AdminForum.columns.activity') ?></th>
                                    <th><?= lang('App.AdminForum.columns.status') ?></th>
                                    <th><?= lang('App.AdminForum.columns.actions') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($topics ?? []) as $topic): ?>
                                    <tr>
                                        <td>
                                            <a class="link-success text-decoration-none fw-semibold" href="<?= base_url('dashboard/forum/topic/' . (int) ($topic['id'] ?? 0)) ?>">
                                                <?= esc($topic['title'] ?? '') ?>
                                            </a>
                                            <div class="small text-muted mt-1">
                                                <?= (int) ($topic['replies'] ?? 0) ?> <?= lang('App.Forum.labels.replies') ?> · <?= (int) ($topic['views'] ?? 0) ?> <?= lang('App.Forum.labels.views') ?>
                                            </div>
                                        </td>
                                        <td><?= esc($topic['category_name'] ?? '-') ?></td>
                                        <td><?= esc($topic['author_name'] ?? '-') ?></td>
                                        <td><?= ! empty($topic['last_post_at']) ? esc(date('d/m/Y H:i', strtotime((string) $topic['last_post_at']))) : '-' ?></td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <span class="forum-status-badge <?= ($topic['status'] ?? '') === 'hidden' ? 'forum-status-hidden' : (($topic['status'] ?? '') === 'locked' ? 'forum-status-locked' : 'forum-status-visible') ?>">
                                                    <?= lang('App.Forum.status.' . ($topic['status'] ?? 'visible')) ?>
                                                </span>
                                                <?php if (! empty($topic['is_pinned'])): ?>
                                                    <span class="forum-status-badge forum-status-pinned"><?= lang('App.Forum.labels.pinned') ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-2">
                                                <form method="post" action="<?= base_url('admin/forum/topics/status/' . (int) ($topic['id'] ?? 0)) ?>" class="d-flex gap-2">
                                                    <?= csrf_field() ?>
                                                    <select name="status" class="form-select form-select-sm">
                                                        <option value="visible" <?= ($topic['status'] ?? '') === 'visible' ? 'selected' : '' ?>><?= lang('App.Forum.status.visible') ?></option>
                                                        <option value="hidden" <?= ($topic['status'] ?? '') === 'hidden' ? 'selected' : '' ?>><?= lang('App.Forum.status.hidden') ?></option>
                                                        <option value="locked" <?= ($topic['status'] ?? '') === 'locked' ? 'selected' : '' ?>><?= lang('App.Forum.status.locked') ?></option>
                                                    </select>
                                                    <button type="submit" class="btn btn-outline-success btn-sm"><?= lang('App.Common.save') ?></button>
                                                </form>
                                                <form method="post" action="<?= base_url('admin/forum/topics/pin/' . (int) ($topic['id'] ?? 0)) ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                                        <?= ! empty($topic['is_pinned']) ? lang('App.AdminForum.actions.unpin') : lang('App.AdminForum.actions.pin') ?>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.AdminForum.empty_topics') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>

    <article class="workspace-panel p-4">
        <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h5 mb-0"><?= lang('App.AdminForum.sections.posts') ?></h2>
            <span class="text-muted small"><?= lang('App.AdminForum.posts_help') ?></span>
        </div>
        <?php if (! empty($posts ?? [])): ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th><?= lang('App.AdminForum.columns.post') ?></th>
                            <th><?= lang('App.AdminForum.columns.topic') ?></th>
                            <th><?= lang('App.AdminForum.columns.author') ?></th>
                            <th><?= lang('App.AdminForum.columns.status') ?></th>
                            <th><?= lang('App.AdminForum.columns.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($posts ?? []) as $post): ?>
                            <tr>
                                <td>
                                    <div class="small text-muted mb-1"><?= ! empty($post['created_at']) ? esc(date('d/m/Y H:i', strtotime((string) $post['created_at']))) : '-' ?></div>
                                    <?= esc(mb_substr((string) ($post['content'] ?? ''), 0, 140)) ?><?= mb_strlen((string) ($post['content'] ?? '')) > 140 ? '...' : '' ?>
                                </td>
                                <td>
                                    <a class="link-success text-decoration-none fw-semibold" href="<?= base_url('dashboard/forum/topic/' . (int) ($post['topic_id'] ?? 0)) ?>">
                                        <?= esc($post['topic_title'] ?? '-') ?>
                                    </a>
                                    <div class="small text-muted"><?= esc($post['category_name'] ?? '-') ?></div>
                                </td>
                                <td><?= esc($post['author_name'] ?? '-') ?></td>
                                <td>
                                    <span class="forum-status-badge <?= ($post['status'] ?? '') === 'hidden' ? 'forum-status-hidden' : 'forum-status-visible' ?>">
                                        <?= lang('App.Forum.status.' . ($post['status'] ?? 'visible')) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="post" action="<?= base_url('admin/forum/posts/status/' . (int) ($post['id'] ?? 0)) ?>" class="d-flex gap-2">
                                        <?= csrf_field() ?>
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="visible" <?= ($post['status'] ?? '') === 'visible' ? 'selected' : '' ?>><?= lang('App.Forum.status.visible') ?></option>
                                            <option value="hidden" <?= ($post['status'] ?? '') === 'hidden' ? 'selected' : '' ?>><?= lang('App.Forum.status.hidden') ?></option>
                                        </select>
                                        <button type="submit" class="btn btn-outline-success btn-sm"><?= lang('App.Common.save') ?></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0"><?= lang('App.AdminForum.empty_posts') ?></p>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>
