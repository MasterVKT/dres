<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2>Modules de formation</h2>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <a href="<?= base_url('admin/training-modules/create') ?>" class="btn btn-success mb-3">Créer un module</a>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Titre</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($modules ?? [] as $m): ?>
                    <tr>
                        <td><?= esc($m['title']) ?></td>
                        <td>
                            <a href="<?= base_url('admin/training-modules/edit/' . $m['id']) ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form method="post" action="<?= base_url('admin/training-modules/delete/' . $m['id']) ?>" class="d-inline"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
