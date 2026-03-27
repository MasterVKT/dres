<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="resources-page-hero resources-page-hero-administrative py-5 py-xl-6">
    <div class="container">
        <span class="section-kicker"><?= lang('App.Resources.administrative_badge') ?></span>
        <h1 class="display-5 fw-bold mb-3"><?= lang('App.Resources.administrative_title') ?></h1>
        <p class="lead mb-0 resources-hero-copy"><?= lang('App.Resources.administrative_intro') ?></p>
    </div>
</section>

<section class="py-5 py-xl-6">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-end mb-4 mb-lg-5">
            <div>
                <h2 class="section-title mb-2"><?= lang('App.Resources.official_documents_title') ?></h2>
                <p class="section-copy mb-0"><?= lang('App.Resources.administrative_group_intro') ?></p>
            </div>
            <a href="<?= base_url('resources') ?>" class="btn btn-outline-success"><?= lang('App.Resources.back_to_hub') ?></a>
        </div>

        <?php if (! empty($administrative ?? [])): ?>
            <div class="row g-4">
                <?php foreach (($administrative ?? []) as $resource): ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="resources-entry-card resources-entry-card-admin h-100">
                            <span class="resources-entry-type"><?= lang('App.Resources.type_administrative') ?></span>
                            <h3 class="h5 mb-2"><?= esc((string) ($resource['title'] ?? '')) ?></h3>
                            <p class="resources-entry-text"><?= esc(mb_strlen($text = (string) ($resource['description'] ?? '')) > 140 ? mb_substr($text, 0, 140) . '...' : $text) ?></p>
                            <div class="resources-entry-meta">
                                <span><?= lang('App.Resources.level_label') ?>: <?= esc((string) ($resource['niveau'] ?? lang('App.Resources.official_documents'))) ?></span>
                                <span><?= lang('App.Resources.downloads_label') ?>: <?= (int) ($resource['downloads'] ?? 0) ?></span>
                            </div>
                            <a href="<?= base_url('resources/detail/' . (int) ($resource['id'] ?? 0)) ?>" class="btn btn-outline-success mt-auto"><?= lang('App.Resources.view_document') ?></a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="resources-empty-state">
                <h2 class="h4 mb-2"><?= lang('App.Resources.empty_administrative_title') ?></h2>
                <p class="mb-0 text-muted"><?= lang('App.Resources.empty_administrative_text') ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
