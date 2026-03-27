<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2><?= esc($module['title']) ?></h2>
    <p class="text-muted"><?= esc($module['description']) ?></p>
    <?php if (!empty($module['objectives'])): ?>
        <h3 class="h6">Objectifs</h3>
        <p><?= esc($module['objectives']) ?></p>
    <?php endif; ?>
    <?php if (session()->has('user_id')): ?>
        <?php if (empty($enrollment)): ?>
            <a href="<?= base_url('training/start/' . $module['id']) ?>" class="btn btn-success">S'inscrire au module</a>
        <?php else: ?>
            <a href="<?= base_url('training/progress/' . $module['id']) ?>" class="btn btn-success">Continuer</a>
            <?php if (!empty($enrollment['certificate_issued'])): ?>
                <a href="<?= base_url('training/certificate/' . $module['id']) ?>" class="btn btn-outline-success">Télécharger le certificat</a>
            <?php elseif (!empty($module['quiz'])): ?>
                <a href="<?= base_url('training/quiz/' . $module['id']) ?>" class="btn btn-outline-success">Passer le quiz</a>
            <?php endif; ?>
        <?php endif; ?>
    <?php else: ?>
        <p class="text-muted">Connectez-vous pour vous inscrire à ce module.</p>
    <?php endif; ?>
    <a href="<?= base_url('training') ?>" class="btn btn-link"><?= lang('App.Common.back') ?></a>
</div>
<?= $this->endSection() ?>
