<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2><?= $item ? 'Modifier l\'actualité' : 'Nouvelle actualité' ?></h2>
    <form method="post" action="<?= $item ? base_url('admin/news/edit/' . $item['id']) : base_url('admin/news/create') ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Titre</label><input type="text" name="title" class="form-control" value="<?= esc($item['title'] ?? old('title')) ?>" required></div>
        <div class="mb-3"><label class="form-label">Contenu</label><textarea name="content" class="form-control" rows="8"><?= esc($item['content'] ?? old('content')) ?></textarea></div>
        <div class="mb-3"><div class="form-check"><input type="checkbox" name="publish" value="1" class="form-check-input" id="publish" <?= !empty($item['published_at']) ? 'checked' : '' ?>><label class="form-check-label" for="publish">Publier</label></div></div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="<?= base_url('admin/news') ?>" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
<?= $this->endSection() ?>
