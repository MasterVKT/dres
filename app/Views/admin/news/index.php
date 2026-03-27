<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2>Actualités</h2>
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <a href="<?= base_url('admin/news/create') ?>" class="btn btn-success mb-3">Créer une actualité</a>
    <table class="table table-striped">
        <thead><tr><th>Titre</th><th>Publiée</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($news ?? [] as $n): ?>
                <tr>
                    <td><?= esc($n['title']) ?></td>
                    <td><?= $n['published_at'] ? 'Oui' : 'Non' ?></td>
                    <td>
                        <a href="<?= base_url('admin/news/edit/' . $n['id']) ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                        <form method="post" action="<?= base_url('admin/news/delete/' . $n['id']) ?>" class="d-inline"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
