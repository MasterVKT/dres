<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="resources-page-hero resources-page-hero-pedagogical py-5 py-xl-6">
    <div class="container">
        <span class="section-kicker"><?= lang('App.Resources.pedagogical_badge') ?></span>
        <h1 class="display-5 fw-bold mb-3"><?= lang('App.Resources.pedagogical_title') ?></h1>
        <p class="lead mb-0 resources-hero-copy"><?= lang('App.Resources.pedagogical_intro') ?></p>
    </div>
</section>

<section class="py-5 py-xl-6">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-end mb-4 mb-lg-5">
            <div>
                <h2 class="section-title mb-2"><?= lang('App.Resources.discipline_groups') ?></h2>
                <p class="section-copy mb-0"><?= lang('App.Resources.pedagogical_group_intro') ?></p>
            </div>
            <a href="<?= base_url('resources') ?>" class="btn btn-outline-success"><?= lang('App.Resources.back_to_hub') ?></a>
        </div>

        <?php if (! empty($disciplinary_by_discipline ?? [])): ?>
            <div class="d-grid gap-4">
                <?php foreach (($disciplinary_by_discipline ?? []) as $discipline => $resources): ?>
                    <article class="resources-discipline-block">
                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                            <div>
                                <h3 class="h4 mb-1"><?= esc((string) $discipline) ?></h3>
                                <p class="text-muted mb-0"><?= lang('App.Resources.discipline_block_copy') ?></p>
                            </div>
                            <span class="badge resources-count-badge"><?= (int) count($resources) ?> <?= lang('App.Resources.documents_count') ?></span>
                        </div>
                        <div class="row g-4">
                            <?php foreach ($resources as $resource): ?>
                                <div class="col-md-6 col-xl-4">
                                    <article class="resources-entry-card h-100">
                                        <span class="resources-entry-type"><?= lang('App.Resources.type_disciplinary') ?></span>
                                        <h4 class="h5 mb-2"><?= esc((string) ($resource['title'] ?? '')) ?></h4>
                                        <p class="resources-entry-text"><?= esc(mb_strlen($text = (string) ($resource['description'] ?? '')) > 140 ? mb_substr($text, 0, 140) . '...' : $text) ?></p>
                                        <div class="resources-entry-meta">
                                            <span><?= lang('App.Resources.level_label') ?>: <?= esc((string) ($resource['niveau'] ?? '-')) ?></span>
                                        </div>
                                        <a href="<?= base_url('resources/detail/' . (int) ($resource['id'] ?? 0)) ?>" class="btn btn-outline-success mt-auto"><?= lang('App.Resources.view_resource') ?></a>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="resources-empty-state">
                <h2 class="h4 mb-2"><?= lang('App.Resources.empty_pedagogical_title') ?></h2>
                <p class="mb-0 text-muted"><?= lang('App.Resources.empty_pedagogical_text') ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
