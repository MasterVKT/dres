<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Demandes d'audience</h1>
            <p class="text-muted mb-0">Mettez a jour les statuts et priorisez le traitement des demandes.</p>
        </div>
        <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary">Retour tableau de bord</a>
    </div>

    <article class="workspace-panel p-4">
        <?php if (!empty($requests ?? [])): ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Telephone</th>
                            <th>WhatsApp</th>
                            <th>Date souhaitee</th>
                            <th>Motif</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($requests ?? []) as $request): ?>
                            <tr>
                                <td><?= esc($request['nom'] ?? '-') ?></td>
                                <td><?= esc($request['telephone'] ?? '-') ?></td>
                                <td><?= esc($request['whatsapp'] ?? '-') ?></td>
                                <td><?= esc($request['date_souhaitee'] ?? '-') ?></td>
                                <td><?= esc(mb_substr((string)($request['motif'] ?? ''), 0, 80)) ?></td>
                                <td>
                                    <form method="post" action="<?= base_url('admin/audiences/update/' . (int)$request['id']) ?>">
                                        <?= csrf_field() ?>
                                        <select name="statut" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="nouvelle" <?= ($request['statut'] ?? '') === 'nouvelle' ? 'selected' : '' ?>>Nouvelle</option>
                                            <option value="confirmee" <?= ($request['statut'] ?? '') === 'confirmee' ? 'selected' : '' ?>>Confirmee</option>
                                            <option value="traitee" <?= ($request['statut'] ?? '') === 'traitee' ? 'selected' : '' ?>>Traitee</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0">Aucune demande d'audience enregistree.</p>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>
