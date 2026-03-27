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

    <div class="workspace-hero mb-4 p-4 p-lg-5">
        <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-end">
            <div>
                <span class="workspace-chip mb-3"><?= lang('App.Dashboard.Teacher.badge') ?></span>
                <h1 class="h2 fw-bold mb-2"><?= lang('App.Dashboard.Teacher.title') ?></h1>
                <p class="mb-0 workspace-lead">
                    <?= lang('App.Dashboard.greeting') ?>, <?= esc($display_name ?? '') ?>.
                    <?= lang('App.Dashboard.Teacher.subtitle') ?>
                </p>
            </div>
            <a href="<?= base_url('dashboard/stats/personal') ?>" class="btn btn-light workspace-cta">
                <?= lang('App.Dashboard.actions.view_stats') ?>
            </a>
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
                <p class="metric-value mb-0"><?= (int) ($contributions_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.metrics.deposits') ?></p>
                <p class="metric-value mb-0"><?= (int) ($deposits_count ?? 0) ?></p>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <article class="workspace-panel p-4 mb-4">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Teacher.activity_chart') ?></h2>
                <canvas id="teacherActivityChart" height="130"></canvas>
            </article>

            <article class="workspace-panel p-4">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Teacher.training_progress') ?></h2>
                <?php if (! empty($enrollments ?? [])): ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= lang('App.Dashboard.columns.module') ?></th>
                                    <th><?= lang('App.Dashboard.columns.progress') ?></th>
                                    <th><?= lang('App.Dashboard.columns.quiz') ?></th>
                                    <th><?= lang('App.Dashboard.columns.certificate') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($enrollments ?? []) as $enrollment): ?>
                                    <tr>
                                        <td>
                                            <a href="<?= base_url('dashboard/training/show/' . (int) ($enrollment['module_id'] ?? 0)) ?>" class="link-success fw-semibold text-decoration-none">
                                                <?= esc($enrollment['module_title'] ?? ('#' . (int) ($enrollment['module_id'] ?? 0))) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="progress workspace-progress">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: <?= (int) ($enrollment['progress_percentage'] ?? 0) ?>%;">
                                                    <?= (int) ($enrollment['progress_percentage'] ?? 0) ?>%
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= (int) ($enrollment['quiz_score'] ?? 0) ?>%</td>
                                        <td>
                                            <?php if (! empty($enrollment['certificate_issued'])): ?>
                                                <span class="badge text-bg-success"><?= lang('App.Dashboard.status.available') ?></span>
                                            <?php else: ?>
                                                <span class="badge text-bg-secondary"><?= lang('App.Dashboard.status.pending') ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Teacher.empty_modules') ?></p>
                <?php endif; ?>
            </article>
        </div>

        <div class="col-xl-4">
            <article class="workspace-panel p-4 mb-4">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.actions.title') ?></h2>
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-success text-start" href="<?= base_url('dashboard/profile') ?>"><?= lang('App.Dashboard.actions.profile') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('resources') ?>"><?= lang('App.Dashboard.actions.resources') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('dashboard/training') ?>"><?= lang('App.Dashboard.actions.training') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('dashboard/forum') ?>"><?= lang('App.Dashboard.actions.forum') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('dashboard/ideas') ?>"><?= lang('App.Dashboard.actions.ideas') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('dashboard/file-deposit') ?>"><?= lang('App.Dashboard.actions.deposit') ?></a>
                </div>
            </article>

            <article class="workspace-panel p-4">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Teacher.deposits_history') ?></h2>
                <?php if (! empty($recent_deposits ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($recent_deposits ?? []) as $deposit): ?>
                            <li class="workspace-list-item">
                                <p class="mb-1 fw-semibold"><?= esc($deposit['service_cible'] ?? '-') ?></p>
                                <p class="small text-muted mb-1">
                                    <?= esc(date('d/m/Y H:i', strtotime((string) ($deposit['created_at'] ?? date('Y-m-d H:i:s'))))) ?>
                                </p>
                                <span class="badge text-bg-light border"><?= esc((string) ($deposit['statut'] ?? 'recu')) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Teacher.empty_deposits') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.sections.recent_resources') ?></h2>
                <?php if (! empty($recent_resources ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($recent_resources ?? []) as $resource): ?>
                            <li class="workspace-list-item">
                                <a href="<?= base_url('resources/detail/' . (int) $resource['id']) ?>" class="text-decoration-none fw-semibold link-success">
                                    <?= esc($resource['title']) ?>
                                </a>
                                <p class="small text-muted mb-0"><?= esc($resource['discipline'] ?? '-') ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.empty.recent_resources') ?></p>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-lg-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.sections.upcoming_events') ?></h2>
                <?php if (! empty($upcoming_events ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($upcoming_events ?? []) as $event): ?>
                            <li class="workspace-list-item">
                                <p class="mb-1 fw-semibold"><?= esc($event['title'] ?? '') ?></p>
                                <p class="small text-muted mb-0"><?= esc(date('d/m/Y', strtotime((string) ($event['date_debut'] ?? date('Y-m-d'))))) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.empty.upcoming_events') ?></p>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-lg-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.sections.published_ideas') ?></h2>
                <?php if (! empty($published_ideas ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($published_ideas ?? []) as $idea): ?>
                            <li class="workspace-list-item">
                                <p class="mb-1 fw-semibold"><?= esc($idea['title'] ?? '') ?></p>
                                <p class="small text-muted mb-0"><?= esc(mb_substr((string) ($idea['content'] ?? ''), 0, 120)) ?>...</p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.empty.published_ideas') ?></p>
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
    const canvas = document.getElementById('teacherActivityChart');
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_labels ?? [], JSON_UNESCAPED_UNICODE) ?>,
            datasets: [{
                label: <?= json_encode(lang('App.Dashboard.metrics.downloads'), JSON_UNESCAPED_UNICODE) ?>,
                data: <?= json_encode($chart_data ?? []) ?>,
                borderColor: '#009739',
                pointBackgroundColor: '#06642b',
                backgroundColor: 'rgba(0, 151, 57, 0.12)',
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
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
