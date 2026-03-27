<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="mb-4">Résultat du suivi</h2>
    <?php if (empty($dossier)): ?>
        <div class="alert alert-warning">Aucun dossier trouvé pour cette référence.</div>
        <a href="<?= base_url('services/track-file') ?>" class="btn btn-outline-success">Nouvelle recherche</a>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p><strong>Référence :</strong> <?= esc($dossier['reference']) ?></p>
                <p><strong>Statut :</strong> <span class="badge bg-<?= ($dossier['statut'] ?? '') === 'valide' ? 'success' : (($dossier['statut'] ?? '') === 'rejete' ? 'danger' : 'secondary') ?>"><?= esc($dossier['statut'] ?? '-') ?></span></p>
                <?php if (!empty($dossier['etape_actuelle'])): ?>
                    <p><strong>Étape actuelle :</strong> <?= esc($dossier['etape_actuelle']) ?></p>
                <?php endif; ?>
                <?php
                $hist = $dossier['historique'] ?? null;
                if ($hist):
                    $arr = is_string($hist) ? json_decode($hist, true) : $hist;
                    if (is_array($arr) && !empty($arr)):
                ?>
                    <h3 class="h6 mt-3">Historique</h3>
                    <ul class="list-group">
                        <?php foreach ($arr as $h): ?>
                            <li class="list-group-item"><?= esc(is_array($h) ? ($h['date'] ?? '') . ' – ' . ($h['libelle'] ?? json_encode($h)) : $h) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; endif; ?>
            </div>
        </div>
        <a href="<?= base_url('services/track-file') ?>" class="btn btn-outline-success mt-3">Autre recherche</a>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
