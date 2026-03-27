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

    <div class="workspace-hero workspace-hero-personnel mb-4 p-4 p-lg-5">
        <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-end">
            <div>
                <span class="workspace-chip mb-3"><?= lang('App.Dashboard.Personnel.badge') ?></span>
                <h1 class="h2 fw-bold mb-2"><?= lang('App.Dashboard.Personnel.title') ?></h1>
                <p class="mb-0 workspace-lead">
                    <?= lang('App.Dashboard.greeting') ?>, <?= esc($display_name ?? '') ?>.
                    <?= lang('App.Dashboard.Personnel.subtitle') ?>
                </p>
            </div>
            <a class="btn btn-light workspace-cta" href="<?= base_url('admin') ?>"><?= lang('App.Dashboard.Personnel.open_backoffice') ?></a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Personnel.metrics.my_admin_docs') ?></p>
                <p class="metric-value mb-0"><?= (int) ($my_admin_docs_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Personnel.metrics.regional_admin_docs') ?></p>
                <p class="metric-value mb-0"><?= (int) ($regional_admin_docs_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Personnel.metrics.pending_audiences') ?></p>
                <p class="metric-value mb-0"><?= (int) ($pending_audiences_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Personnel.metrics.active_dossiers') ?></p>
                <p class="metric-value mb-0"><?= (int) ($active_dossiers_count ?? 0) ?></p>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Personnel.forms.title') ?></h2>
                <form method="post" action="<?= base_url('dashboard/service-personnel/resources/upload') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="personnel_resource_title" class="form-label"><?= lang('App.Dashboard.columns.title') ?></label>
                        <input id="personnel_resource_title" class="form-control" type="text" name="title" value="<?= esc(old('title')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="personnel_resource_desc" class="form-label"><?= lang('App.Dashboard.columns.description') ?></label>
                        <textarea id="personnel_resource_desc" class="form-control" name="description" rows="3"><?= esc(old('description')) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="personnel_resource_level" class="form-label"><?= lang('App.Dashboard.columns.level') ?></label>
                        <input id="personnel_resource_level" class="form-control" type="text" name="niveau" value="<?= esc(old('niveau')) ?>" placeholder="Ex: Services centraux">
                    </div>
                    <div class="mb-3">
                        <label for="personnel_resource_files" class="form-label"><?= lang('App.Dashboard.Personnel.forms.files') ?></label>
                        <input id="personnel_resource_files" class="form-control" type="file" name="files[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.zip">
                        <small class="text-muted"><?= lang('App.Dashboard.Personnel.forms.files_help') ?></small>
                    </div>
                    <button type="submit" class="btn btn-success"><?= lang('App.Dashboard.Personnel.forms.submit') ?></button>
                </form>
            </article>
        </div>
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Personnel.sections.my_resources') ?></h2>
                <?php if (! empty($my_admin_docs ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($my_admin_docs ?? []) as $doc): ?>
                            <li class="workspace-list-item">
                                <a class="link-success text-decoration-none fw-semibold" href="<?= base_url('resources/detail/' . (int) ($doc['id'] ?? 0)) ?>">
                                    <?= esc($doc['title'] ?? '') ?>
                                </a>
                                <p class="small text-muted mb-0"><?= esc(date('d/m/Y H:i', strtotime((string) ($doc['created_at'] ?? date('Y-m-d H:i:s'))))) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Personnel.empty.my_resources') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Personnel.sections.quick_actions') ?></h2>
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/forum') ?>"><?= lang('App.Dashboard.Personnel.actions.forum_moderation') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/resources') ?>"><?= lang('App.Dashboard.Personnel.actions.manage_resources') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/audiences') ?>"><?= lang('App.Dashboard.Personnel.actions.manage_audiences') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/dossiers') ?>"><?= lang('App.Dashboard.Personnel.actions.manage_dossiers') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/stats') ?>"><?= lang('App.Dashboard.Personnel.actions.view_stats') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('dashboard/file-deposit') ?>"><?= lang('App.Dashboard.Personnel.actions.file_deposit') ?></a>
                </div>
            </article>
        </div>
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Personnel.sections.recent_audiences') ?></h2>
                <?php if (! empty($recent_audiences ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($recent_audiences ?? []) as $request): ?>
                            <li class="workspace-list-item">
                                <p class="mb-1 fw-semibold"><?= esc($request['nom'] ?? '-') ?></p>
                                <p class="small text-muted mb-1"><?= esc($request['telephone'] ?? '-') ?></p>
                                <span class="badge text-bg-light border"><?= esc($request['statut'] ?? '-') ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Personnel.empty.audiences') ?></p>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Personnel.sections.recent_dossiers') ?></h2>
                <?php if (! empty($recent_dossiers ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($recent_dossiers ?? []) as $dossier): ?>
                            <li class="workspace-list-item">
                                <p class="mb-1 fw-semibold"><?= esc($dossier['reference'] ?? '-') ?></p>
                                <p class="small text-muted mb-1"><?= esc($dossier['categorie'] ?? '-') ?></p>
                                <span class="badge text-bg-light border"><?= esc($dossier['statut'] ?? '-') ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Personnel.empty.dossiers') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>

    <article class="workspace-panel p-4">
        <h2 class="h5 mb-3"><?= lang('App.Dashboard.Teacher.activity_chart') ?></h2>
        <canvas id="servicePersonnelActivityChart" height="120"></canvas>
    </article>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('servicePersonnelActivityChart');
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
                borderColor: '#0a5f2f',
                pointBackgroundColor: '#0a5f2f',
                backgroundColor: 'rgba(10, 95, 47, 0.12)',
                fill: true,
                tension: 0.3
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
