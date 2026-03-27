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

    <div class="workspace-hero <?= !empty($is_admin) ? 'workspace-hero-admin' : 'workspace-hero-personnel' ?> mb-4 p-4 p-lg-5">
        <span class="workspace-chip mb-3">
            <?= !empty($is_admin) ? 'Back-office Admin DRES' : 'Back-office Service du Personnel' ?>
        </span>
        <h1 class="h2 fw-bold mb-2">
            <?= !empty($is_admin) ? 'Pilotage regional' : 'Pilotage administratif' ?>
        </h1>
        <p class="mb-0 workspace-lead">
            <?= !empty($is_admin)
                ? 'Supervisez les utilisateurs, les contenus, les services et les statistiques regionales.'
                : 'Gerez les ressources administratives, les audiences et le suivi des dossiers du public.' ?>
        </p>
    </div>

    <div class="row g-3 mb-4">
        <?php if (!empty($is_admin)): ?>
            <div class="col-sm-6 col-xl-3">
                <article class="metric-card h-100">
                    <p class="metric-label">Utilisateurs</p>
                    <p class="metric-value mb-0"><?= (int)($total_users ?? 0) ?></p>
                </article>
            </div>
            <div class="col-sm-6 col-xl-3">
                <article class="metric-card h-100">
                    <p class="metric-label">Inscriptions en attente</p>
                    <p class="metric-value mb-0"><?= (int)($pending_users ?? 0) ?></p>
                </article>
            </div>
        <?php else: ?>
            <div class="col-sm-6 col-xl-3">
                <article class="metric-card h-100">
                    <p class="metric-label">Mes publications admin</p>
                    <p class="metric-value mb-0"><?= (int)($my_admin_resources ?? 0) ?></p>
                </article>
            </div>
            <div class="col-sm-6 col-xl-3">
                <article class="metric-card h-100">
                    <p class="metric-label">Ressources administratives</p>
                    <p class="metric-value mb-0"><?= (int)($administrative_resources ?? 0) ?></p>
                </article>
            </div>
        <?php endif; ?>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label">Ressources totales</p>
                <p class="metric-value mb-0"><?= (int)($total_resources ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label">Demandes d'audience (nouvelles)</p>
                <p class="metric-value mb-0"><?= (int)($pending_audiences ?? 0) ?></p>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3">Actions rapides</h2>
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/forum') ?>"><?= lang('App.AdminForum.actions.manage_forum') ?></a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/resources') ?>">Gestion des ressources</a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/audiences') ?>">Demandes d'audience</a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/dossiers') ?>">Suivi des dossiers</a>
                    <a class="btn btn-outline-success text-start" href="<?= base_url('admin/stats') ?>">Statistiques</a>
                    <?php if (!empty($is_admin)): ?>
                        <a class="btn btn-outline-success text-start" href="<?= base_url('admin/users') ?>">Gestion utilisateurs</a>
                        <a class="btn btn-outline-success text-start" href="<?= base_url('admin/training-modules') ?>">Modules de formation</a>
                        <a class="btn btn-outline-success text-start" href="<?= base_url('admin/map') ?>">Carte des etablissements</a>
                        <a class="btn btn-outline-success text-start" href="<?= base_url('admin/news') ?>">Actualites</a>
                        <a class="btn btn-outline-success text-start" href="<?= base_url('admin/events') ?>">Evenements</a>
                        <a class="btn btn-outline-success text-start" href="<?= base_url('admin/ideas') ?>">Moderation idees</a>
                        <a class="btn btn-outline-success text-start" href="<?= base_url('admin/settings') ?>">Parametres</a>
                    <?php endif; ?>
                </div>
            </article>
        </div>
        <div class="col-xl-8">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3">Vue rapide des ressources</h2>
                <canvas id="adminResourceChart" height="120"></canvas>
            </article>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h6 mb-2">Dossiers actifs</h2>
                <p class="display-6 mb-0"><?= (int)($active_dossiers ?? 0) ?></p>
            </article>
        </div>
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h6 mb-2">Ressources administratives</h2>
                <p class="display-6 mb-0"><?= (int)($administrative_resources ?? 0) ?></p>
            </article>
        </div>
        <div class="col-xl-4">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h6 mb-2">Ressources disciplinaires</h2>
                <p class="display-6 mb-0"><?= (int)($disciplinary_resources ?? 0) ?></p>
            </article>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3">Dernieres ressources administratives</h2>
                <?php if (!empty($recent_admin_resources ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($recent_admin_resources ?? []) as $item): ?>
                            <li class="workspace-list-item">
                                <a class="link-success text-decoration-none fw-semibold" href="<?= base_url('resources/detail/' . (int)$item['id']) ?>">
                                    <?= esc($item['title']) ?>
                                </a>
                                <p class="small text-muted mb-0"><?= esc(date('d/m/Y H:i', strtotime((string)($item['created_at'] ?? date('Y-m-d H:i:s'))))) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0">Aucune ressource administrative recente.</p>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3">Demandes d'audience recentes</h2>
                <?php if (!empty($recent_audiences ?? [])): ?>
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
                    <p class="text-muted mb-0">Aucune demande recente.</p>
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
    const canvas = document.getElementById('adminResourceChart');
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: ['Administratives', 'Disciplinaires'],
            datasets: [{
                data: [<?= (int)($administrative_resources ?? 0) ?>, <?= (int)($disciplinary_resources ?? 0) ?>],
                backgroundColor: ['#0b6a35', '#1b5a9a']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>
<?= $this->endSection() ?>
