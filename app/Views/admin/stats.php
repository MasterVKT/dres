<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Statistiques regionales</h1>
            <p class="text-muted mb-0">
                <?= !empty($is_admin)
                    ? 'Vue complete des indicateurs DRES Littoral.'
                    : 'Vue limitee aux indicateurs operationnels du service du personnel.' ?>
            </p>
        </div>
        <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary">Retour tableau de bord</a>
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
                    <p class="metric-label">Comptes en attente</p>
                    <p class="metric-value mb-0"><?= (int)($pending_users ?? 0) ?></p>
                </article>
            </div>
        <?php endif; ?>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label">Ressources administratives</p>
                <p class="metric-value mb-0"><?= (int)($administrative_resources ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label">Ressources disciplinaires</p>
                <p class="metric-value mb-0"><?= (int)($disciplinary_resources ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label">Demandes d'audience nouvelles</p>
                <p class="metric-value mb-0"><?= (int)($pending_audiences ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label">Dossiers actifs</p>
                <p class="metric-value mb-0"><?= (int)($active_dossiers ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label">Etablissements</p>
                <p class="metric-value mb-0"><?= (int)($total_establishments ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label">Total ressources</p>
                <p class="metric-value mb-0"><?= (int)($total_resources ?? 0) ?></p>
            </article>
        </div>
    </div>

    <?php if (!empty($is_admin)): ?>
        <article class="workspace-panel p-4">
            <h2 class="h5 mb-3">Repartition des roles</h2>
            <canvas id="roleStatsChart" height="120"></canvas>
        </article>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>

<?php if (!empty($is_admin)): ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('roleStatsChart');
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const rows = <?= json_encode($role_distribution ?? [], JSON_UNESCAPED_UNICODE) ?>;
    const labels = rows.map(function (row) { return row.role || '-'; });
    const values = rows.map(function (row) { return Number(row.total || 0); });

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Utilisateurs par role',
                data: values,
                backgroundColor: 'rgba(0, 151, 57, 0.22)',
                borderColor: '#06642b',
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
<?php endif; ?>
