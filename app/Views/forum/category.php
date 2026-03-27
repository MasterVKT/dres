<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<section class="container py-5 forum-page">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb forum-breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('dashboard/forum') ?>"><?= lang('App.Forum.breadcrumb_forum') ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($category['name'] ?? '') ?></li>
        </ol>
    </nav>

    <div class="forum-section-header p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-end">
            <div>
                <span class="forum-section-chip mb-3"><?= lang('App.Forum.labels.category') ?></span>
                <h1 class="h2 fw-bold mb-2"><?= esc($category['name'] ?? '') ?></h1>
                <p class="text-muted mb-0"><?= esc($category['description'] ?? '') ?></p>
            </div>
            <a href="<?= base_url('dashboard/forum/new') ?>" class="btn btn-success workspace-cta"><?= lang('App.Forum.actions.new_topic') ?></a>
        </div>
    </div>

    <?php if (! empty($topics ?? [])): ?>
        <div class="d-grid gap-3">
            <?php foreach (($topics ?? []) as $topic): ?>
                <article class="forum-topic-card">
                    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <?php if (! empty($topic['is_pinned'])): ?>
                                    <span class="forum-status-badge forum-status-pinned"><?= lang('App.Forum.labels.pinned') ?></span>
                                <?php endif; ?>
                                <?php if (($topic['status'] ?? 'visible') === 'locked'): ?>
                                    <span class="forum-status-badge forum-status-locked"><?= lang('App.Forum.status.locked') ?></span>
                                <?php endif; ?>
                            </div>
                            <h2 class="h4 mb-2">
                                <a class="text-decoration-none link-success" href="<?= base_url('dashboard/forum/topic/' . (int) ($topic['id'] ?? 0)) ?>">
                                    <?= esc($topic['title'] ?? '') ?>
                                </a>
                            </h2>
                            <div class="forum-topic-meta">
                                <span><?= lang('App.Forum.labels.author') ?>: <strong><?= esc($topic['author_name'] ?? '-') ?></strong></span>
                                <span><?= lang('App.Forum.labels.replies') ?>: <strong><?= (int) ($topic['replies'] ?? 0) ?></strong></span>
                                <span><?= lang('App.Forum.labels.views') ?>: <strong><?= (int) ($topic['views'] ?? 0) ?></strong></span>
                            </div>
                        </div>
                        <div class="forum-topic-side">
                            <span class="forum-side-label"><?= lang('App.Forum.labels.latest_activity') ?></span>
                            <strong><?= ! empty($topic['last_post_at']) ? esc(date('d/m/Y H:i', strtotime((string) $topic['last_post_at']))) : '-' ?></strong>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <article class="forum-empty-state p-4 p-lg-5 text-center">
            <h2 class="h4 mb-2"><?= lang('App.Forum.empty_topics_title') ?></h2>
            <p class="text-muted mb-3"><?= lang('App.Forum.empty_topics_text') ?></p>
            <a href="<?= base_url('dashboard/forum/new') ?>" class="btn btn-success"><?= lang('App.Forum.actions.new_topic') ?></a>
        </article>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
