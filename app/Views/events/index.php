<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h1 class="mb-4">Événements</h1>
    <?php if (empty($events)): ?>
        <p class="text-muted">Aucun événement pour le moment.</p>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($events as $e): ?>
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1"><?= esc($e['title']) ?></h5>
                        <small><?= $e['date_debut'] ? date('d/m/Y', strtotime($e['date_debut'])) : '' ?></small>
                    </div>
                    <?php if (!empty($e['description'])): ?>
                        <p class="mb-1"><?= esc($e['description']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($e['location'])): ?>
                        <small class="text-muted"><?= esc($e['location']) ?></small>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
