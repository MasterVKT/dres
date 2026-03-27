<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2><?= esc($module['title']) ?></h2>
    <div class="mb-3">
        <div class="progress" style="height:1.5rem">
            <div class="progress-bar bg-success" role="progressbar" style="width:<?= (int)($enrollment['progress_percentage'] ?? 0) ?>%"><?= (int)($enrollment['progress_percentage'] ?? 0) ?>%</div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="content"><?= $module['content'] ?></div>
        </div>
    </div>
    <form method="post" class="mt-3">
        <?= csrf_field() ?>
        <input type="hidden" name="progress" value="100">
        <button type="submit" class="btn btn-success">Marquer comme lu</button>
    </form>
    <?php $quiz = json_decode($module['quiz'] ?? '[]', true); if (!empty($quiz)): ?>
        <a href="<?= base_url('training/quiz/' . $module['id']) ?>" class="btn btn-outline-success mt-2">Passer le quiz</a>
    <?php endif; ?>
    <a href="<?= base_url('training') ?>" class="btn btn-link"><?= lang('App.Common.back') ?></a>
</div>
<?= $this->endSection() ?>
