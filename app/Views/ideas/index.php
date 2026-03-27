<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="mb-4">Boîte à idées</h2>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h3 class="h6">Proposer une idée</h3>
            <form method="post" action="<?= base_url('dashboard/ideas') ?>">
                <?= csrf_field() ?>
                <div class="mb-2"><input type="text" name="title" class="form-control" placeholder="Titre" value="<?= esc(old('title')) ?>" required></div>
                <div class="mb-2"><textarea name="content" class="form-control" rows="3" placeholder="Votre suggestion..." required><?= esc(old('content')) ?></textarea></div>
                <div class="form-check mb-2"><input type="checkbox" name="is_anonymous" value="1" class="form-check-input" id="anon"><label class="form-check-label" for="anon">Soumettre en anonyme</label></div>
                <button type="submit" class="btn btn-success">Soumettre</button>
            </form>
        </div>
    </div>
    <h3 class="h6">Idées publiées</h3>
    <?php foreach (array_filter($ideas ?? [], fn($i) => ($i['status'] ?? '') === 'publiee') as $idea): ?>
        <div class="card mb-2">
            <div class="card-body">
                <h5 class="card-title"><?= esc($idea['title']) ?></h5>
                <p class="card-text"><?= esc($idea['content']) ?></p>
                <form method="post" action="<?= base_url('dashboard/ideas/like/' . $idea['id']) ?>" class="d-inline"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-success"><?= (int)($idea['likes'] ?? 0) ?> like(s)</button></form>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (empty(array_filter($ideas ?? [], fn($i) => ($i['status'] ?? '') === 'publiee'))): ?>
        <p class="text-muted">Aucune idée publiée pour le moment.</p>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
