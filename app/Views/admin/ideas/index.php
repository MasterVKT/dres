<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2>Modération – Boîte à idées</h2>
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Titre</th><th>Contenu</th><th>Statut</th><th>Likes</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($ideas ?? [] as $i): ?>
                    <tr>
                        <td><?= esc($i['title']) ?></td>
                        <td><?= esc(mb_substr($i['content'] ?? '', 0, 80)) ?>…</td>
                        <td><?= esc($i['status']) ?></td>
                        <td><?= (int)($i['likes'] ?? 0) ?></td>
                        <td>
                            <form method="post" action="<?= base_url('admin/ideas/status/' . $i['id']) ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                    <option value="nouvelle" <?= ($i['status'] ?? '') === 'nouvelle' ? 'selected' : '' ?>>Nouvelle</option>
                                    <option value="etudiee" <?= ($i['status'] ?? '') === 'etudiee' ? 'selected' : '' ?>>Étudiée</option>
                                    <option value="publiee" <?= ($i['status'] ?? '') === 'publiee' ? 'selected' : '' ?>>Publiée</option>
                                    <option value="rejetee" <?= ($i['status'] ?? '') === 'rejetee' ? 'selected' : '' ?>>Rejetée</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
