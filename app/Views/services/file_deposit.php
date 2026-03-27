<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="mb-4">Dépôt de fichiers</h2>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= base_url('dashboard/file-deposit') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="service_cible" class="form-label">Service destinataire</label>
                    <input type="text" name="service_cible" id="service_cible" class="form-control" value="<?= esc(old('service_cible')) ?>" placeholder="Ex: Service du personnel" required>
                </div>
                <div class="mb-3">
                    <label for="files" class="form-label">Fichiers (PDF, DOC, images – max 50 Mo chacun)</label>
                    <input type="file" name="files[]" id="files" class="form-control" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xlsx">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message (optionnel)</label>
                    <textarea name="message" id="message" class="form-control" rows="3"><?= esc(old('message')) ?></textarea>
                </div>
                <button type="submit" class="btn btn-success">Déposer</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
