<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1"><?= lang('App.AdminUsers.edit_title') ?></h1>
            <p class="text-muted mb-0"><?= lang('App.AdminUsers.edit_subtitle') ?></p>
        </div>
        <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary"><?= lang('App.AdminUsers.back') ?></a>
    </div>

    <article class="workspace-panel p-4">
        <form method="post" action="<?= base_url('admin/users/edit/' . (int) $user['id']) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label"><?= lang('App.AdminUsers.email') ?></label>
                    <input type="text" class="form-control" value="<?= esc($user['email'] ?? '-') ?>" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label"><?= lang('App.AdminUsers.matricule') ?></label>
                    <input type="text" class="form-control" value="<?= esc($user['matricule'] ?? '-') ?>" disabled>
                </div>
                <div class="col-md-4">
                    <label for="edit_role" class="form-label"><?= lang('App.AdminUsers.role') ?></label>
                    <select id="edit_role" name="role" class="form-select" required>
                        <option value="personnel" <?= ($user['role'] ?? '') === 'personnel' ? 'selected' : '' ?>>Enseignant / Personnel</option>
                        <option value="inspecteur" <?= ($user['role'] ?? '') === 'inspecteur' ? 'selected' : '' ?>>Inspecteur pedagogique</option>
                        <option value="service_personnel" <?= ($user['role'] ?? '') === 'service_personnel' ? 'selected' : '' ?>>Service du personnel</option>
                        <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin DRES</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="edit_active" class="form-label"><?= lang('App.AdminUsers.active') ?></label>
                    <select id="edit_active" name="is_active" class="form-select">
                        <option value="0" <?= empty($user['is_active']) ? 'selected' : '' ?>><?= lang('App.AdminUsers.active_no') ?></option>
                        <option value="1" <?= ! empty($user['is_active']) ? 'selected' : '' ?>><?= lang('App.AdminUsers.active_yes') ?></option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="edit_review" class="form-label"><?= lang('App.AdminUsers.review_status') ?></label>
                    <select id="edit_review" name="profile_review_status" class="form-select">
                        <?php $reviewStatus = (string) ($user['profile_review_status'] ?? 'draft'); ?>
                        <option value="draft" <?= $reviewStatus === 'draft' ? 'selected' : '' ?>><?= lang('App.AdminUsers.review_draft') ?></option>
                        <option value="submitted" <?= $reviewStatus === 'submitted' ? 'selected' : '' ?>><?= lang('App.AdminUsers.review_submitted') ?></option>
                        <option value="reviewed" <?= $reviewStatus === 'reviewed' ? 'selected' : '' ?>><?= lang('App.AdminUsers.review_reviewed') ?></option>
                    </select>
                </div>
                <div class="col-12">
                    <div class="workspace-panel bg-light-subtle border border-success-subtle p-3 rounded-4">
                        <div class="d-flex justify-content-between align-items-center gap-3">
                            <span class="fw-semibold"><?= lang('App.AdminUsers.completion') ?></span>
                            <span><?= (int) ($user['profile_completion_percentage'] ?? 0) ?>%</span>
                        </div>
                        <div class="progress mt-2" style="height: 0.55rem;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: <?= (int) ($user['profile_completion_percentage'] ?? 0) ?>%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success"><?= lang('App.Common.save') ?></button>
                <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary"><?= lang('App.Common.cancel') ?></a>
            </div>
        </form>
    </article>
</section>
<?= $this->endSection() ?>
