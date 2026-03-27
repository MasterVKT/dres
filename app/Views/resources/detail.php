<?= $this->extend('templates/layout') ?>

<?php
$resource = $resource ?? [];
$files = json_decode($resource['files'] ?? '[]', true);
$files = is_array($files) ? $files : [];
$isDisciplinary = (bool) ($is_disciplinary ?? false);
$typeLabel = $isDisciplinary ? lang('App.Resources.type_disciplinary') : lang('App.Resources.type_administrative');
$typeBadgeClass = $isDisciplinary ? 'resources-detail-badge-pedagogical' : 'resources-detail-badge-administrative';
$introText = $isDisciplinary ? lang('App.Resources.detail_pedagogical_intro') : lang('App.Resources.detail_administrative_intro');
?>

<?= $this->section('content') ?>
<section class="py-5 py-xl-6">
    <div class="container">
        <div class="resources-detail-shell">
            <div class="row g-4 g-xl-5">
                <div class="col-lg-8">
                    <span class="resources-detail-badge <?= esc($typeBadgeClass) ?>"><?= esc($typeLabel) ?></span>
                    <h1 class="display-6 fw-bold mt-3 mb-3"><?= esc((string) ($resource['title'] ?? '')) ?></h1>
                    <p class="lead mb-4"><?= esc($introText) ?></p>

                    <div class="resources-detail-meta mb-4">
                        <?php if ($isDisciplinary): ?>
                            <span><?= lang('App.Resources.discipline_label') ?>: <?= esc((string) ($resource['discipline'] ?? lang('App.Resources.uncategorized'))) ?></span>
                        <?php endif; ?>
                        <span><?= lang('App.Resources.level_label') ?>: <?= esc((string) ($resource['niveau'] ?? '-')) ?></span>
                        <span><?= lang('App.Resources.views_label') ?>: <?= (int) ($resource['views'] ?? 0) + 1 ?></span>
                        <span><?= lang('App.Resources.downloads_label') ?>: <?= (int) ($resource['downloads'] ?? 0) ?></span>
                    </div>

                    <article class="resources-detail-panel mb-4">
                        <h2 class="h5 mb-3"><?= lang('App.Resources.description_title') ?></h2>
                        <p class="mb-0 text-muted"><?= esc((string) ($resource['description'] ?? lang('App.Resources.no_description'))) ?></p>
                    </article>

                    <?php if ($isDisciplinary): ?>
                        <article class="resources-detail-panel">
                            <div class="d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center mb-3">
                                <div>
                                    <h2 class="h5 mb-1"><?= lang('App.Resources.comments_title') ?></h2>
                                    <p class="text-muted mb-0"><?= lang('App.Resources.comments_intro') ?></p>
                                </div>
                            </div>

                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                            <?php endif; ?>

                            <?php if (! empty($comments ?? [])): ?>
                                <div class="d-grid gap-2 mb-4">
                                    <?php foreach (($comments ?? []) as $comment): ?>
                                        <div class="resources-comment-item">
                                            <p class="mb-0 small"><?= esc((string) ($comment['content'] ?? '')) ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted"><?= lang('App.Resources.comments_empty') ?></p>
                            <?php endif; ?>

                            <?php if (session()->has('user_id')): ?>
                                <form method="post" class="mt-3">
                                    <?= csrf_field() ?>
                                    <div class="mb-3">
                                        <label for="resource_comment" class="form-label"><?= lang('App.Resources.comment_field') ?></label>
                                        <textarea id="resource_comment" name="content" class="form-control" rows="3" required minlength="3" placeholder="<?= esc(lang('App.Resources.comment_placeholder')) ?>"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success"><?= lang('App.Resources.comment_submit') ?></button>
                                </form>
                            <?php endif; ?>
                        </article>
                    <?php endif; ?>
                </div>

                <div class="col-lg-4">
                    <aside class="resources-download-panel">
                        <h2 class="h5 mb-3"><?= lang('App.Resources.files_title') ?></h2>
                        <?php if (! empty($files)): ?>
                            <div class="d-grid gap-3">
                                <?php foreach ($files as $index => $file): ?>
                                    <?php $name = $file['name'] ?? (lang('App.Resources.file_label') . ' ' . ($index + 1)); ?>
                                    <div class="resources-file-item">
                                        <div>
                                            <p class="fw-semibold mb-1"><?= esc((string) $name) ?></p>
                                            <p class="small text-muted mb-0"><?= lang('App.Resources.download_ready') ?></p>
                                        </div>
                                        <a href="<?= base_url('resources/download/' . (int) ($resource['id'] ?? 0) . '/' . $index) ?>" class="btn btn-success btn-sm"><?= lang('App.Resources.download_action') ?></a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0"><?= lang('App.Resources.files_empty') ?></p>
                        <?php endif; ?>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
