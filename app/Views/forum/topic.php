<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<section class="container py-5 forum-page">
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

    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb forum-breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('dashboard/forum') ?>"><?= lang('App.Forum.breadcrumb_forum') ?></a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('dashboard/forum/category/' . (int) ($topic['category_id'] ?? 0)) ?>"><?= esc($topic['category_name'] ?? '-') ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($topic['title'] ?? '') ?></li>
        </ol>
    </nav>

    <div class="forum-thread-shell p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <?php if (! empty($topic['is_pinned'])): ?>
                        <span class="forum-status-badge forum-status-pinned"><?= lang('App.Forum.labels.pinned') ?></span>
                    <?php endif; ?>
                    <span class="forum-status-badge <?= ($topic['status'] ?? 'visible') === 'locked' ? 'forum-status-locked' : 'forum-status-visible' ?>">
                        <?= lang('App.Forum.status.' . (($topic['status'] ?? 'visible') === 'locked' ? 'locked' : 'visible')) ?>
                    </span>
                </div>
                <h1 class="h2 fw-bold mb-2"><?= esc($topic['title'] ?? '') ?></h1>
                <div class="forum-topic-meta">
                    <span><?= lang('App.Forum.labels.author') ?>: <strong><?= esc($topic['author_name'] ?? '-') ?></strong></span>
                    <span><?= lang('App.Forum.labels.views') ?>: <strong><?= (int) ($topic['views'] ?? 0) ?></strong></span>
                    <span><?= lang('App.Forum.labels.replies') ?>: <strong><?= (int) ($topic['replies'] ?? 0) ?></strong></span>
                    <span><?= lang('App.Forum.labels.latest_activity') ?>: <strong><?= ! empty($topic['last_post_at']) ? esc(date('d/m/Y H:i', strtotime((string) $topic['last_post_at']))) : '-' ?></strong></span>
                </div>
            </div>
        </div>
    </div>

    <div class="d-grid gap-3 mb-4">
        <?php foreach (($posts ?? []) as $index => $post): ?>
            <article class="forum-post-card <?= $index === 0 ? 'forum-post-card-opening' : '' ?>">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                    <div>
                        <span class="forum-post-author"><?= esc($post['author_name'] ?? '-') ?></span>
                        <?php if ($index === 0): ?>
                            <span class="forum-opening-badge ms-2"><?= lang('App.Forum.labels.opening_post') ?></span>
                        <?php endif; ?>
                    </div>
                    <span class="forum-post-date"><?= ! empty($post['created_at']) ? esc(date('d/m/Y H:i', strtotime((string) $post['created_at']))) : '-' ?></span>
                </div>
                <p class="mb-0 forum-post-content"><?= nl2br(esc($post['content'] ?? '')) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (($topic['status'] ?? 'visible') === 'locked'): ?>
        <article class="forum-locked-panel p-4">
            <h2 class="h5 mb-2"><?= lang('App.Forum.locked_title') ?></h2>
            <p class="mb-0"><?= lang('App.Forum.locked_text') ?></p>
        </article>
    <?php else: ?>
        <article class="forum-reply-panel p-4 p-lg-5">
            <h2 class="h4 mb-2"><?= lang('App.Forum.reply_title') ?></h2>
            <p class="text-muted mb-4"><?= lang('App.Forum.reply_intro') ?></p>
            <form method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="forum_reply_content" class="form-label"><?= lang('App.Forum.reply_field') ?></label>
                    <textarea id="forum_reply_content" name="content" class="form-control" rows="5" required><?= esc(old('content')) ?></textarea>
                </div>
                <button type="submit" class="btn btn-success"><?= lang('App.Forum.actions.send_reply') ?></button>
            </form>
        </article>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
