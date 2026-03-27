<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h1 class="mb-4"><?= lang('App.Nav.contact') ?></h1>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Formulaire de contact</h2>
                    <form method="post" action="<?= base_url('contact') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" name="nom" id="nom" class="form-control" value="<?= esc(old('nom')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?= esc(old('email')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea name="message" id="message" class="form-control" rows="4" required><?= esc(old('message')) ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-success"><?= lang('App.Common.submit') ?></button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Message anonyme au Délégué</h2>
                    <p class="small text-muted">Votre message sera transmis au Délégué régional. Aucune identification n'est enregistrée.</p>
                    <form method="post" action="<?= base_url('message-delegue') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="content" class="form-label">Votre message</label>
                            <textarea name="content" id="content" class="form-control" rows="4" required minlength="10"><?= esc(old('content')) ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-outline-success">Envoyer anonymement</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
