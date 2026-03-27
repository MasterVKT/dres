<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <article>
        <h1 class="mb-3"><?= esc($item['title']) ?></h1>
        <p class="text-muted small"><?= $item['published_at'] ? date('d/m/Y', strtotime($item['published_at'])) : '' ?></p>
        <div class="content">
            <?= $item['content'] ?>
        </div>
    </article>
    <a href="<?= base_url('news') ?>" class="btn btn-outline-success mt-3"><?= lang('App.Common.back') ?></a>
</div>
<?= $this->endSection() ?>
