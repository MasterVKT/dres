<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Suivi des dossiers</h1>
            <p class="text-muted mb-0">Consultez les references, categories et etapes actuelles des dossiers.</p>
        </div>
        <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary">Retour tableau de bord</a>
    </div>

    <article class="workspace-panel p-4">
        <?php if (!empty($dossiers ?? [])): ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Categorie</th>
                            <th>Nom demandeur</th>
                            <th>Date creation</th>
                            <th>Mise a jour</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($dossiers ?? []) as $dossier): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($dossier['reference'] ?? '-') ?></td>
                                <td><?= esc($dossier['categorie'] ?? '-') ?></td>
                                <td><?= esc($dossier['nom_demandeur'] ?? '-') ?></td>
                                <td><?= esc(date('d/m/Y H:i', strtotime((string)($dossier['created_at'] ?? date('Y-m-d H:i:s'))))) ?></td>
                                <td>
                                    <form method="post" action="<?= base_url('admin/dossiers/update/' . (int)$dossier['id']) ?>" class="d-grid gap-2">
                                        <?= csrf_field() ?>
                                        <select name="statut" class="form-select form-select-sm">
                                            <option value="recu" <?= ($dossier['statut'] ?? '') === 'recu' ? 'selected' : '' ?>>Recu</option>
                                            <option value="en_traitement" <?= ($dossier['statut'] ?? '') === 'en_traitement' ? 'selected' : '' ?>>En traitement</option>
                                            <option value="valide" <?= ($dossier['statut'] ?? '') === 'valide' ? 'selected' : '' ?>>Valide</option>
                                            <option value="rejete" <?= ($dossier['statut'] ?? '') === 'rejete' ? 'selected' : '' ?>>Rejete</option>
                                        </select>
                                        <input name="etape_actuelle" type="text" class="form-control form-control-sm" value="<?= esc($dossier['etape_actuelle'] ?? '') ?>" placeholder="Etape actuelle">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0">Aucun dossier disponible.</p>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>
