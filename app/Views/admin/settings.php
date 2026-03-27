<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2>Paramètres du site</h2>
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <form method="post" action="<?= base_url('admin/settings') ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Chiffre clé – Établissements</label><input type="text" name="key_figures_establishments" class="form-control" value="<?= esc($key_figures_establishments ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Chiffre clé – Enseignants</label><input type="text" name="key_figures_teachers" class="form-control" value="<?= esc($key_figures_teachers ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Chiffre clé – Élèves</label><input type="text" name="key_figures_students" class="form-control" value="<?= esc($key_figures_students ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Créneaux audience (texte libre)</label><textarea name="audience_slots" class="form-control" rows="4"><?= esc($audience_slots ?? '') ?></textarea></div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
</div>
<?= $this->endSection() ?>
