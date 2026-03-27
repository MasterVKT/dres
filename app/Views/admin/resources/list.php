<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1"><?= lang('App.Resources.admin_manage_title') ?></h1>
            <p class="text-muted mb-0">
                <?= ($role ?? '') === 'service_personnel'
                    ? lang('App.Resources.admin_manage_intro_personnel')
                    : lang('App.Resources.admin_manage_intro') ?>
            </p>
        </div>
        <a href="<?= base_url('admin/resources/upload') ?>" class="btn btn-success"><?= lang('App.Resources.admin_new') ?></a>
    </div>

    <article class="workspace-panel p-4">
        <?php if (!empty($resources ?? [])): ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th><?= lang('App.Dashboard.columns.title') ?></th>
                            <th><?= lang('App.Resources.admin_type_label') ?></th>
                            <th><?= lang('App.Resources.discipline_label') ?></th>
                            <th><?= lang('App.Resources.level_label') ?></th>
                            <th><?= lang('App.Resources.downloads_label') ?></th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($resources ?? []) as $resource): ?>
                            <tr>
                                <td>
                                    <a class="text-decoration-none fw-semibold link-success" href="<?= base_url('resources/detail/' . (int)$resource['id']) ?>">
                                        <?= esc($resource['title'] ?? '') ?>
                                    </a>
                                </td>
                                <td>
                                    <span class="badge text-bg-light border">
                                        <?= esc(match ((string) ($resource['type'] ?? '')) {
                                            'disciplinary' => lang('App.Resources.admin_type_disciplinary'),
                                            'administrative' => lang('App.Resources.admin_type_administrative'),
                                            'training_module' => lang('App.Resources.admin_type_training'),
                                            default => '-',
                                        }) ?>
                                    </span>
                                </td>
                                <td><?= esc($resource['discipline'] ?? '-') ?></td>
                                <td><?= esc($resource['niveau'] ?? '-') ?></td>
                                <td><?= (int)($resource['downloads'] ?? 0) ?></td>
                                <td><?= esc(date('d/m/Y H:i', strtotime((string)($resource['created_at'] ?? date('Y-m-d H:i:s'))))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0"><?= lang('App.Resources.admin_empty') ?></p>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>
