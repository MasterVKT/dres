<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="mb-4">Demande d'audience</h2>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h3 class="h6 text-muted">Créneaux disponibles</h3>
            <p><?= nl2br(esc($audience_slots ?? 'Contactez l\'administration pour les créneaux.')) ?></p>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= base_url('services/request-audience') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom complet</label>
                    <input type="text" name="nom" id="nom" class="form-control" value="<?= esc(old('nom')) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="tel" name="telephone" id="telephone" class="form-control" value="<?= esc(old('telephone')) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="whatsapp" class="form-label">WhatsApp (optionnel)</label>
                    <input type="tel" name="whatsapp" id="whatsapp" class="form-control" value="<?= esc(old('whatsapp')) ?>" placeholder="Pour confirmation rapide">
                </div>
                <div class="mb-3">
                    <label for="date_souhaitee" class="form-label">Date souhaitée</label>
                    <input type="date" name="date_souhaitee" id="date_souhaitee" class="form-control" value="<?= esc(old('date_souhaitee')) ?>">
                </div>
                <div class="mb-3">
                    <label for="motif" class="form-label">Motif de l'audience</label>
                    <textarea name="motif" id="motif" class="form-control" rows="4" required><?= esc(old('motif')) ?></textarea>
                </div>
                <button type="submit" class="btn btn-success">Envoyer la demande</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
