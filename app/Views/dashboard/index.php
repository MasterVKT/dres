<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="mb-4">Tableau de bord</h2>
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h6 text-muted">Ressources téléchargées</h3>
                    <p class="display-6 mb-0"><?= (int)($downloads ?? 0) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h6 text-muted">Modules complétés</h3>
                    <p class="display-6 mb-0"><?= (int)($my_modules ?? 0) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <a href="<?= base_url('dashboard/stats/personal') ?>" class="btn btn-outline-success w-100 py-3">Voir mes statistiques</a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h6">Activité (exemple)</h3>
                    <canvas id="chart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h3 class="h6">Dernières ressources</h3>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($recent_resources ?? [] as $r): ?>
                            <li><a href="<?= base_url('resources/detail/' . $r['id']) ?>"><?= esc($r['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if (empty($recent_resources)): ?><p class="text-muted small mb-0">Aucune ressource récente.</p><?php endif; ?>
                </div>
            </div>
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h3 class="h6">Prochains événements</h3>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($events ?? [] as $e): ?>
                            <li><?= esc($e['title']) ?> – <?= $e['date_debut'] ? date('d/m/Y', strtotime($e['date_debut'])) : '' ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if (empty($events)): ?><p class="text-muted small mb-0">Aucun événement à venir.</p><?php endif; ?>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="h6">Idées publiées</h3>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($ideas ?? [] as $i): ?>
                            <li><?= esc($i['title']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php if (empty($ideas)): ?><p class="text-muted small mb-0">Aucune idée publiée.</p><?php endif; ?>
                </div>
            </div>
</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    new Chart(document.getElementById('chart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_labels ?? ['Jan','Fév','Mar']) ?>,
            datasets: [{ label: 'Téléchargements', data: <?= json_encode($chart_data ?? [12,19,3]) ?>, borderColor: '#009739', tension: 0.3 }]
        },
        options: { responsive: true, maintainAspectRatio: true }
    });
});
</script>
<?= $this->endSection() ?>
