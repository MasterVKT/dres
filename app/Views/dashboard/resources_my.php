<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="mb-4">Mes ressources</h2>
    <?php if (empty($resources)): ?>
        <p class="text-muted">Aucune ressource.</p>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($resources as $r): ?>
                <a href="<?= base_url('resources/detail/' . $r['id']) ?>" class="list-group-item list-group-item-action">
                    <?= esc($r['title']) ?> <span class="badge bg-secondary"><?= esc($r['type']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <a href="<?= base_url('dashboard') ?>" class="btn btn-link mt-3"><?= lang('App.Common.back') ?></a>
</div>
<?= $this->endSection() ?>
