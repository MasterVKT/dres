<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1"><?= lang('App.AdminUsers.title') ?></h1>
            <p class="text-muted mb-0"><?= lang('App.AdminUsers.subtitle') ?></p>
        </div>
        <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary"><?= lang('App.AdminUsers.back') ?></a>
    </div>

    <article class="workspace-panel p-4">
        <?php if (! empty($users ?? [])): ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th><?= lang('App.AdminUsers.matricule') ?></th>
                            <th><?= lang('App.AdminUsers.email') ?></th>
                            <th><?= lang('App.AdminUsers.role') ?></th>
                            <th><?= lang('App.AdminUsers.active') ?></th>
                            <th><?= lang('App.AdminUsers.completion') ?></th>
                            <th><?= lang('App.AdminUsers.review_status') ?></th>
                            <th><?= lang('App.AdminUsers.created_at') ?></th>
                            <th><?= lang('App.AdminUsers.action') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($users ?? []) as $user): ?>
                            <tr>
                                <td><?= esc($user['matricule'] ?? '-') ?></td>
                                <td><?= esc($user['email'] ?? '-') ?></td>
                                <td><span class="badge text-bg-light border"><?= esc($user['role'] ?? '-') ?></span></td>
                                <td><?= ! empty($user['is_active']) ? lang('App.AdminUsers.active_yes') : lang('App.AdminUsers.active_no') ?></td>
                                <td>
                                    <div class="small fw-semibold mb-1"><?= (int) ($user['profile_completion_percentage'] ?? 0) ?>%</div>
                                    <div class="progress" style="height: 0.45rem;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= (int) ($user['profile_completion_percentage'] ?? 0) ?>%;"></div>
                                    </div>
                                </td>
                                <td>
                                    <?php $status = (string) ($user['profile_review_status'] ?? 'draft'); ?>
                                    <span class="badge <?= $status === 'reviewed' ? 'text-bg-success' : ($status === 'submitted' ? 'text-bg-warning' : 'text-bg-secondary') ?>">
                                        <?= lang('App.AdminUsers.review_' . $status) ?>
                                    </span>
                                </td>
                                <td><?= esc(date('d/m/Y H:i', strtotime((string) ($user['created_at'] ?? date('Y-m-d H:i:s'))))) ?></td>
                                <td><a class="btn btn-sm btn-outline-success" href="<?= base_url('admin/users/edit/' . (int) $user['id']) ?>"><?= lang('App.AdminUsers.edit') ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0"><?= lang('App.AdminUsers.empty') ?></p>
        <?php endif; ?>
    </article>
</section>
<?= $this->endSection() ?>
