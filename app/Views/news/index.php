<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h1 class="mb-4"><?= lang('App.Nav.news') ?></h1>
    <div class="row g-4">
        <?php if (empty($news)): ?>
            <p class="text-muted">Aucune actualité pour le moment.</p>
        <?php else: ?>
            <?php foreach ($news as $n): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <?php if (!empty($n['image'])): ?>
                            <img src="/files/photo/<?= esc($n['image']) ?>" class="card-img-top" alt="" style="height:180px;object-fit:cover">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($n['title']) ?></h5>
                            <p class="card-text small text-muted"><?= esc(mb_strlen($c = strip_tags($n['content'] ?? '')) > 120 ? mb_substr($c, 0, 120) . '…' : $c) ?></p>
                            <a href="<?= base_url('news/' . ($n['slug'] ?? $n['id'])) ?>" class="btn btn-success btn-sm"><?= lang('App.Common.read_more') ?></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php if (isset($pager) && $pager): ?>
        <div class="mt-4"><?= $pager->links() ?></div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
