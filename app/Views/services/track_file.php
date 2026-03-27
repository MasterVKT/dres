<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="mb-4">Suivi de dossier</h2>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= base_url('services/track-file') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="reference" class="form-label">Référence du dossier</label>
                    <input type="text" name="reference" id="reference" class="form-control" value="<?= esc(old('reference')) ?>" placeholder="Ex: DRES-2026-001" required>
                </div>
                <button type="submit" class="btn btn-success">Vérifier le statut</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
