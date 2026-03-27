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

    <div class="forum-hero p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-end">
            <div>
                <span class="workspace-chip mb-3"><?= lang('App.Forum.badge') ?></span>
                <h1 class="h2 fw-bold mb-2"><?= lang('App.Forum.index_title') ?></h1>
                <p class="forum-hero-copy mb-0"><?= lang('App.Forum.index_intro') ?></p>
            </div>
            <a href="<?= base_url('dashboard/forum/new') ?>" class="btn btn-light workspace-cta"><?= lang('App.Forum.actions.new_topic') ?></a>
        </div>
    </div>

    <?php if (! empty($categories ?? [])): ?>
        <div class="row g-4">
            <?php foreach (($categories ?? []) as $category): ?>
                <div class="col-md-6 col-xl-4">
                    <article class="forum-category-card h-100">
                        <div class="forum-category-body">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <h2 class="h4 mb-2"><?= esc($category['name'] ?? '') ?></h2>
                                    <p class="text-muted mb-0"><?= esc($category['description'] ?? '') ?></p>
                                </div>
                                <span class="forum-count-badge"><?= (int) ($category['topics_count'] ?? 0) ?> <?= lang('App.Forum.labels.topics_short') ?></span>
                            </div>
                            <div class="forum-category-meta mb-4">
                                <span><?= lang('App.Forum.labels.latest_activity') ?></span>
                                <strong>
                                    <?= ! empty($category['latest_activity_at']) ? esc(date('d/m/Y H:i', strtotime((string) $category['latest_activity_at']))) : esc(lang('App.Forum.labels.no_activity')) ?>
                                </strong>
                            </div>
                            <a href="<?= base_url('dashboard/forum/category/' . (int) ($category['id'] ?? 0)) ?>" class="btn btn-outline-success">
                                <?= lang('App.Forum.actions.open_category') ?>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <article class="forum-empty-state p-4 p-lg-5 text-center">
            <h2 class="h4 mb-2"><?= lang('App.Forum.empty_categories_title') ?></h2>
            <p class="text-muted mb-0"><?= lang('App.Forum.empty_categories_text') ?></p>
        </article>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
