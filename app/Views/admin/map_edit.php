<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2>Modifier l'établissement</h2>
    <form method="post" action="<?= base_url('admin/map/edit/' . $establishment['id']) ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Nom</label><input type="text" name="nom" class="form-control" value="<?= esc($establishment['nom']) ?>" required></div>
        <div class="mb-3"><label class="form-label">Type</label><select name="type" class="form-select" required><option value="public" <?= ($establishment['type'] ?? '') === 'public' ? 'selected' : '' ?>>Public</option><option value="prive" <?= ($establishment['type'] ?? '') === 'prive' ? 'selected' : '' ?>>Privé</option><option value="technique" <?= ($establishment['type'] ?? '') === 'technique' ? 'selected' : '' ?>>Technique</option><option value="general" <?= ($establishment['type'] ?? '') === 'general' ? 'selected' : '' ?>>Général</option></select></div>
        <div class="mb-3"><label class="form-label">Département</label><select name="departement" class="form-select" required><option value="Wouri" <?= ($establishment['departement'] ?? '') === 'Wouri' ? 'selected' : '' ?>>Wouri</option><option value="Moungo" <?= ($establishment['departement'] ?? '') === 'Moungo' ? 'selected' : '' ?>>Moungo</option><option value="Sanaga-Maritime" <?= ($establishment['departement'] ?? '') === 'Sanaga-Maritime' ? 'selected' : '' ?>>Sanaga-Maritime</option><option value="Nkam" <?= ($establishment['departement'] ?? '') === 'Nkam' ? 'selected' : '' ?>>Nkam</option></select></div>
        <div class="mb-3"><label class="form-label">Latitude</label><input type="text" name="latitude" class="form-control" value="<?= esc($establishment['latitude'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Longitude</label><input type="text" name="longitude" class="form-control" value="<?= esc($establishment['longitude'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Effectif</label><input type="number" name="effectif" class="form-control" value="<?= esc($establishment['effectif'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Contact</label><input type="text" name="contact" class="form-control" value="<?= esc($establishment['contact'] ?? '') ?>"></div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="<?= base_url('admin/map') ?>" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
<?= $this->endSection() ?>
