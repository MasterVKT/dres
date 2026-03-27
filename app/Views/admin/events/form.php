<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2><?= $item ? 'Modifier l\'événement' : 'Nouvel événement' ?></h2>
    <form method="post" action="<?= $item ? base_url('admin/events/edit/' . $item['id']) : base_url('admin/events/create') ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Titre</label><input type="text" name="title" class="form-control" value="<?= esc($item['title'] ?? old('title')) ?>" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?= esc($item['description'] ?? old('description')) ?></textarea></div>
        <div class="mb-3"><label class="form-label">Date début</label><input type="date" name="date_debut" class="form-control" value="<?= esc($item['date_debut'] ?? old('date_debut')) ?>" required></div>
        <div class="mb-3"><label class="form-label">Date fin</label><input type="date" name="date_fin" class="form-control" value="<?= esc($item['date_fin'] ?? old('date_fin')) ?>"></div>
        <div class="mb-3"><label class="form-label">Lieu</label><input type="text" name="location" class="form-control" value="<?= esc($item['location'] ?? old('location')) ?>"></div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="<?= base_url('admin/events') ?>" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
<?= $this->endSection() ?>
