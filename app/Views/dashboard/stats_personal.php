<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <div class="workspace-hero mb-4 p-4 p-lg-5">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-end">
            <div>
                <span class="workspace-chip mb-3"><?= lang('App.Dashboard.Stats.badge') ?></span>
                <h1 class="h2 fw-bold mb-2"><?= lang('App.Dashboard.Stats.title') ?></h1>
                <p class="mb-0 workspace-lead"><?= lang('App.Dashboard.Stats.subtitle') ?></p>
            </div>
            <a href="<?= base_url('dashboard') ?>" class="btn btn-light workspace-cta"><?= lang('App.Common.back') ?></a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.metrics.downloads') ?></p>
                <p class="metric-value mb-0"><?= (int) ($downloads_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.metrics.completed_modules') ?></p>
                <p class="metric-value mb-0"><?= (int) ($completed_modules ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.metrics.contributions') ?></p>
                <p class="metric-value mb-0"><?= (int) ($contributions ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.metrics.deposits') ?></p>
                <p class="metric-value mb-0"><?= (int) ($deposits_count ?? 0) ?></p>
            </article>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Stats.activity_chart') ?></h2>
                <canvas id="personalStatsChart" height="120"></canvas>
            </article>
        </div>
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Stats.module_table') ?></h2>
                <?php if (! empty($enrollments ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($enrollments ?? []) as $enrollment): ?>
                            <li class="workspace-list-item">
                                <p class="mb-1 fw-semibold"><?= esc($enrollment['module_title'] ?? ('#' . (int) ($enrollment['module_id'] ?? 0))) ?></p>
                                <p class="small text-muted mb-0">
                                    <?= (int) ($enrollment['progress_percentage'] ?? 0) ?>% ·
                                    <?= (int) ($enrollment['quiz_score'] ?? 0) ?>%
                                    <?php if (! empty($enrollment['certificate_issued'])): ?>
                                        · <?= lang('App.Dashboard.status.available') ?>
                                    <?php endif; ?>
                                </p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Stats.empty_modules') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('personalStatsChart');
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart_labels ?? [], JSON_UNESCAPED_UNICODE) ?>,
            datasets: [{
                label: <?= json_encode(lang('App.Dashboard.metrics.downloads'), JSON_UNESCAPED_UNICODE) ?>,
                data: <?= json_encode($chart_data ?? []) ?>,
                borderColor: '#06642b',
                backgroundColor: 'rgba(0, 151, 57, 0.22)',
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
