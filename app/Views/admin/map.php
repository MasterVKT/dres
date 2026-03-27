<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2>Gestion carte des établissements</h2>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <div class="card mb-4">
        <div class="card-body">
            <h3 class="h6">Ajouter un établissement</h3>
            <form id="admin-map-add" method="post" action="<?= base_url('admin/map/add') ?>" class="row g-3">
                <?= csrf_field() ?>
                <div class="col-md-3"><input type="text" name="nom" class="form-control" placeholder="Nom" required></div>
                <div class="col-md-2"><select name="type" class="form-select" required><option value="public">Public</option><option value="prive">Privé</option><option value="technique">Technique</option><option value="general">Général</option></select></div>
                <div class="col-md-2"><select name="departement" class="form-select" required><option value="Wouri">Wouri</option><option value="Moungo">Moungo</option><option value="Sanaga-Maritime">Sanaga-Maritime</option><option value="Nkam">Nkam</option></select></div>
                <div class="col-md-2"><input type="text" name="latitude" class="form-control" placeholder="Latitude"></div>
                <div class="col-md-2"><input type="text" name="longitude" class="form-control" placeholder="Longitude"></div>
                <div class="col-md-2"><button type="submit" class="btn btn-success">Ajouter</button></div>
            </form>
            <div class="row g-2 mt-2">
                <div class="col-md-2"><input type="number" name="effectif" class="form-control" placeholder="Effectif" form="admin-map-add"></div>
                <div class="col-md-2"><input type="text" name="contact" class="form-control" placeholder="Contact" form="admin-map-add"></div>
            </div>
        </div>
    </div>
    <table class="table table-striped">
        <thead><tr><th>Nom</th><th>Type</th><th>Département</th><th>Lat/Long</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($establishments as $e): ?>
                <tr>
                    <td><?= esc($e['nom']) ?></td>
                    <td><?= esc($e['type']) ?></td>
                    <td><?= esc($e['departement']) ?></td>
                    <td><?= esc($e['latitude'] ?? '-') ?>, <?= esc($e['longitude'] ?? '-') ?></td>
                    <td>
                        <a href="<?= base_url('admin/map/edit/' . $e['id']) ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                        <form method="post" action="<?= base_url('admin/map/delete/' . $e['id']) ?>" class="d-inline"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
