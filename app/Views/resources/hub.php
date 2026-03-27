<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="resources-hub-hero py-5 py-xl-6">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="section-kicker"><?= lang('App.Resources.kicker') ?></span>
                <h1 class="display-5 fw-bold mb-3"><?= lang('App.Resources.hub_title') ?></h1>
                <p class="lead mb-3"><?= lang('App.Resources.hub_intro') ?></p>
                <p class="mb-0 resources-hero-copy"><?= lang('App.Resources.hub_copy') ?></p>
            </div>
            <div class="col-lg-5">
                <div class="resources-hero-panel">
                    <div class="resources-stat">
                        <span class="resources-stat-value"><?= (int) ($pedagogical_count ?? 0) ?></span>
                        <span class="resources-stat-label"><?= lang('App.Resources.pedagogical_title') ?></span>
                    </div>
                    <div class="resources-stat">
                        <span class="resources-stat-value"><?= (int) ($administrative_count ?? 0) ?></span>
                        <span class="resources-stat-label"><?= lang('App.Resources.administrative_title') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 py-xl-6">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <article class="resources-path-card resources-path-pedagogical h-100">
                    <span class="resources-path-badge"><?= lang('App.Resources.pedagogical_badge') ?></span>
                    <h2 class="h3 mb-3"><?= lang('App.Resources.pedagogical_title') ?></h2>
                    <p class="resources-path-text"><?= lang('App.Resources.pedagogical_intro') ?></p>
                    <?php if (! empty($latest_pedagogical ?? [])): ?>
                        <div class="d-grid gap-2 mb-4">
                            <?php foreach (($latest_pedagogical ?? []) as $resource): ?>
                                <div class="resources-mini-item">
                                    <span class="fw-semibold"><?= esc((string) ($resource['title'] ?? '')) ?></span>
                                    <span class="small text-muted"><?= esc((string) ($resource['discipline'] ?? lang('App.Resources.uncategorized'))) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <a href="<?= base_url('resources/pedagogiques') ?>" class="btn btn-light btn-lg"><?= lang('App.Resources.view_pedagogical') ?></a>
                </article>
            </div>
            <div class="col-lg-6">
                <article class="resources-path-card resources-path-administrative h-100">
                    <span class="resources-path-badge"><?= lang('App.Resources.administrative_badge') ?></span>
                    <h2 class="h3 mb-3"><?= lang('App.Resources.administrative_title') ?></h2>
                    <p class="resources-path-text"><?= lang('App.Resources.administrative_intro') ?></p>
                    <?php if (! empty($latest_administrative ?? [])): ?>
                        <div class="d-grid gap-2 mb-4">
                            <?php foreach (($latest_administrative ?? []) as $resource): ?>
                                <div class="resources-mini-item">
                                    <span class="fw-semibold"><?= esc((string) ($resource['title'] ?? '')) ?></span>
                                    <span class="small text-muted"><?= esc((string) ($resource['niveau'] ?? lang('App.Resources.official_documents'))) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <a href="<?= base_url('resources/administratives') ?>" class="btn btn-light btn-lg"><?= lang('App.Resources.view_administrative') ?></a>
                </article>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
