<?= $this->extend('templates/layout') ?>

<?= $this->section('content') ?>
<section class="container py-5 workspace-page">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1"><?= lang('App.Resources.admin_upload_title') ?></h1>
            <p class="text-muted mb-0">
                <?= ($role ?? '') === 'service_personnel'
                    ? lang('App.Resources.admin_upload_intro_personnel')
                    : lang('App.Resources.admin_upload_intro') ?>
            </p>
        </div>
        <a href="<?= base_url('admin/resources') ?>" class="btn btn-outline-secondary"><?= lang('App.Resources.admin_back_list') ?></a>
    </div>

    <article class="workspace-panel p-4">
        <form method="post" action="<?= base_url('admin/resources/upload') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="resource_type" class="form-label"><?= lang('App.Resources.admin_type_label') ?></label>
                    <select id="resource_type" name="type" class="form-select" required>
                        <option value="">Selectionner...</option>
                        <?php foreach (($allowed_types ?? []) as $type): ?>
                            <option value="<?= esc($type) ?>" <?= old('type') === $type ? 'selected' : '' ?>>
                                <?= esc(match ($type) {
                                    'disciplinary' => lang('App.Resources.admin_type_disciplinary'),
                                    'administrative' => lang('App.Resources.admin_type_administrative'),
                                    'training_module' => lang('App.Resources.admin_type_training'),
                                    default => $type,
                                }) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted"><?= lang('App.Resources.admin_type_help') ?></small>
                </div>
                <div class="col-md-8">
                    <label for="resource_title" class="form-label"><?= lang('App.Dashboard.columns.title') ?></label>
                    <input id="resource_title" type="text" name="title" class="form-control" value="<?= esc(old('title')) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="resource_discipline" class="form-label"><?= lang('App.Resources.discipline_label') ?></label>
                    <input id="resource_discipline" type="text" name="discipline" class="form-control" value="<?= esc(old('discipline')) ?>" placeholder="Ex: Mathematiques">
                    <small class="text-muted"><?= lang('App.Resources.admin_discipline_help') ?></small>
                </div>
                <div class="col-md-6">
                    <label for="resource_level" class="form-label"><?= lang('App.Resources.level_label') ?></label>
                    <input id="resource_level" type="text" name="niveau" class="form-control" value="<?= esc(old('niveau')) ?>" placeholder="Ex: Terminale / Note de service">
                    <small class="text-muted"><?= lang('App.Resources.admin_level_help') ?></small>
                </div>
                <div class="col-12">
                    <label for="resource_description" class="form-label"><?= lang('App.Dashboard.columns.description') ?></label>
                    <textarea id="resource_description" name="description" class="form-control" rows="3"><?= esc(old('description')) ?></textarea>
                </div>
                <div class="col-12">
                    <label for="resource_files" class="form-label"><?= lang('App.Resources.files_title') ?></label>
                    <input id="resource_files" type="file" name="files[]" class="form-control" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.mp4,.mp3,.zip">
                    <small class="text-muted"><?= lang('App.Resources.admin_files_help') ?></small>
                </div>
            </div>
            <div class="mt-4 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success"><?= lang('App.Common.save') ?></button>
                <a href="<?= base_url('admin/resources') ?>" class="btn btn-outline-secondary"><?= lang('App.Common.cancel') ?></a>
            </div>
        </form>
    </article>
</section>
<?= $this->endSection() ?>
