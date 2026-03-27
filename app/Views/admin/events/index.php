<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2>Événements</h2>
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <a href="<?= base_url('admin/events/create') ?>" class="btn btn-success mb-3">Créer un événement</a>
    <table class="table table-striped">
        <thead><tr><th>Titre</th><th>Date début</th><th>Lieu</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($events ?? [] as $e): ?>
                <tr>
                    <td><?= esc($e['title']) ?></td>
                    <td><?= esc($e['date_debut'] ?? '-') ?></td>
                    <td><?= esc($e['location'] ?? '-') ?></td>
                    <td>
                        <a href="<?= base_url('admin/events/edit/' . $e['id']) ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                        <form method="post" action="<?= base_url('admin/events/delete/' . $e['id']) ?>" class="d-inline"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
