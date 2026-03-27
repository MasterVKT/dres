<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2><?= $module ? 'Modifier le module' : 'Créer un module' ?></h2>
    <form method="post" action="<?= $module ? base_url('admin/training-modules/edit/' . $module['id']) : base_url('admin/training-modules/create') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="title" class="form-control" value="<?= esc($module['title'] ?? old('title')) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2"><?= esc($module['description'] ?? old('description')) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Objectifs</label>
            <textarea name="objectives" class="form-control" rows="2"><?= esc($module['objectives'] ?? old('objectives')) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Contenu (HTML)</label>
            <textarea name="content" class="form-control" rows="8"><?= esc($module['content'] ?? old('content')) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Quiz (JSON: [{"question":"...","options":["A","B"],"correct_index":0}] )</label>
            <textarea name="quiz" class="form-control" rows="6"><?= esc($module['quiz'] ?? old('quiz') ?? '[]') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Durée (minutes)</label>
            <input type="number" name="duration_minutes" class="form-control" value="<?= esc($module['duration_minutes'] ?? old('duration_minutes')) ?>" min="0">
        </div>
        <button type="submit" class="btn btn-success"><?= $module ? 'Enregistrer' : 'Créer' ?></button>
        <a href="<?= base_url('admin/training-modules') ?>" class="btn btn-outline-secondary">Annuler</a>
    </form>
</div>
<?= $this->endSection() ?>
