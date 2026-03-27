<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<section class="auth-shell py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="auth-panel overflow-hidden">
                    <div class="row g-0">
                        <div class="col-lg-5 auth-panel-aside p-4 p-lg-5">
                            <span class="section-kicker"><?= lang('App.Auth.register') ?></span>
                            <h1 class="display-6 fw-bold mb-3"><?= lang('App.Auth.register') ?></h1>
                            <p class="auth-copy mb-4"><?= lang('App.Auth.register_intro') ?></p>
                            <div class="auth-note">
                                <strong><?= lang('App.Auth.profile_required') ?></strong>
                            </div>
                        </div>
                        <div class="col-lg-7 p-4 p-lg-5 bg-white">
                            <h2 class="h4 mb-4"><?= lang('App.Auth.register') ?></h2>
                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
                            <?php endif; ?>
                            <?php $validation = \Config\Services::validation(); ?>
                            <?php if ($validation->getErrors()): ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        <?php foreach ($validation->getErrors() as $error): ?>
                                            <li><?= esc($error) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form method="post" action="<?= base_url('register') ?>" class="row g-3">
                                <?= csrf_field() ?>
                                <div class="col-md-6">
                                    <label for="matricule" class="form-label"><?= lang('App.Auth.matricule') ?></label>
                                    <input type="text" name="matricule" id="matricule" class="form-control form-control-lg" value="<?= esc(old('matricule')) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label"><?= lang('App.Auth.email') ?></label>
                                    <input type="email" name="email" id="email" class="form-control form-control-lg" value="<?= esc(old('email')) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="password" class="form-label"><?= lang('App.Auth.password') ?></label>
                                    <input type="password" name="password" id="password" class="form-control form-control-lg" required minlength="8">
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirm" class="form-label"><?= lang('App.Auth.password_confirm') ?></label>
                                    <input type="password" name="password_confirm" id="password_confirm" class="form-control form-control-lg" required minlength="8">
                                </div>
                                <div class="col-12 d-grid d-sm-flex gap-2 pt-2">
                                    <button type="submit" class="btn btn-success btn-lg px-4"><?= lang('App.Auth.register') ?></button>
                                    <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary btn-lg px-4"><?= lang('App.Auth.login') ?></a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
