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
                <span class="workspace-chip mb-3"><?= lang('App.Dashboard.Admin.badge') ?></span>
                <h1 class="h2 fw-bold mb-2"><?= lang('App.Dashboard.Admin.title') ?></h1>
                <p class="mb-0 workspace-lead">
                    <?= lang('App.Dashboard.greeting') ?>, <?= esc($admin_display_name ?? '') ?>.
                    <?= lang('App.Dashboard.Admin.subtitle') ?>
                </p>
            </div>
            <a class="btn btn-light workspace-cta" href="<?= base_url('admin') ?>"><?= lang('App.Dashboard.Admin.open_backoffice') ?></a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Admin.metrics.total_users') ?></p>
                <p class="metric-value mb-0"><?= (int) ($total_users ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Admin.metrics.pending_users') ?></p>
                <p class="metric-value mb-0"><?= (int) ($pending_user_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Admin.metrics.total_resources') ?></p>
                <p class="metric-value mb-0"><?= (int) ($total_resources ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Admin.metrics.pending_ideas') ?></p>
                <p class="metric-value mb-0"><?= (int) ($ideas_pending_count ?? 0) ?></p>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Admin.sections.quick_actions') ?></h2>
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/users') ?>"><?= lang('App.Dashboard.Admin.actions.users') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/forum') ?>"><?= lang('App.Dashboard.Admin.actions.forum') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/resources') ?>"><?= lang('App.Dashboard.Admin.actions.resources') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/training-modules') ?>"><?= lang('App.Dashboard.Admin.actions.training') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/map') ?>"><?= lang('App.Dashboard.Admin.actions.map') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/news') ?>"><?= lang('App.Dashboard.Admin.actions.news') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/events') ?>"><?= lang('App.Dashboard.Admin.actions.events') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/ideas') ?>"><?= lang('App.Dashboard.Admin.actions.ideas') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/settings') ?>"><?= lang('App.Dashboard.Admin.actions.settings') ?></a>
                </div>
            </article>
        </div>
        <div class="col-xl-8">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Admin.sections.overview_chart') ?></h2>
                <canvas id="adminOverviewChart" height="120"></canvas>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Admin.sections.recent_admin_docs') ?></h2>
                <?php if (! empty($recent_admin_docs ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($recent_admin_docs ?? []) as $resource): ?>
                            <li class="workspace-list-item">
                                <a class="link-success text-decoration-none fw-semibold" href="<?= base_url('resources/detail/' . (int) ($resource['id'] ?? 0)) ?>">
                                    <?= esc($resource['title'] ?? '') ?>
                                </a>
                                <p class="small text-muted mb-0"><?= esc(date('d/m/Y H:i', strtotime((string) ($resource['created_at'] ?? date('Y-m-d H:i:s'))))) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Admin.empty.recent_admin_docs') ?></p>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Admin.sections.recent_disciplinary') ?></h2>
                <?php if (! empty($recent_disciplinary ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($recent_disciplinary ?? []) as $resource): ?>
                            <li class="workspace-list-item">
                                <a class="link-success text-decoration-none fw-semibold" href="<?= base_url('resources/detail/' . (int) ($resource['id'] ?? 0)) ?>">
                                    <?= esc($resource['title'] ?? '') ?>
                                </a>
                                <p class="small text-muted mb-0"><?= esc($resource['discipline'] ?? '-') ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Admin.empty.recent_disciplinary') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h6 mb-2"><?= lang('App.Dashboard.Admin.metrics.total_establishments') ?></h2>
                <p class="display-6 mb-0"><?= (int) ($total_establishments ?? 0) ?></p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h6 mb-2"><?= lang('App.Dashboard.Admin.metrics.pending_audiences') ?></h2>
                <p class="display-6 mb-0"><?= (int) ($pending_audiences_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-md-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h6 mb-2"><?= lang('App.Dashboard.Admin.metrics.active_dossiers') ?></h2>
                <p class="display-6 mb-0"><?= (int) ($active_dossiers_count ?? 0) ?></p>
            </article>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartCanvas = document.getElementById('adminOverviewChart');
    if (!chartCanvas || typeof Chart === 'undefined') {
        return;
    }

    const roleRows = <?= json_encode($role_distribution ?? [], JSON_UNESCAPED_UNICODE) ?>;
    const labels = roleRows.map(function (row) { return row.role || '-'; });
    const data = roleRows.map(function (row) { return Number(row.total || 0); });

    new Chart(chartCanvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: <?= json_encode(lang('App.Dashboard.Admin.chart.role_distribution'), JSON_UNESCAPED_UNICODE) ?>,
                data: data,
                borderColor: '#12365b',
                backgroundColor: 'rgba(18, 54, 91, 0.18)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
});
</script>
<?= $this->endSection() ?>
