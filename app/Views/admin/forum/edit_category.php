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
            <h1 class="h3 mb-1"><?= lang('App.AdminForum.category_edit_title') ?></h1>
            <p class="text-muted mb-0"><?= lang('App.AdminForum.category_edit_intro') ?></p>
        </div>
        <a href="<?= base_url('admin/forum/categories') ?>" class="btn btn-outline-secondary"><?= lang('App.AdminForum.actions.back_categories') ?></a>
    </div>

    <article class="workspace-panel p-4">
        <form method="post" action="<?= base_url('admin/forum/categories/edit/' . (int) ($category['id'] ?? 0)) ?>" class="row g-3">
            <?= csrf_field() ?>
            <div class="col-md-6">
                <label class="form-label" for="edit_forum_category_name"><?= lang('App.AdminForum.form.name') ?></label>
                <input id="edit_forum_category_name" type="text" name="name" class="form-control" value="<?= esc(old('name', $category['name'] ?? '')) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="edit_forum_category_slug"><?= lang('App.AdminForum.form.slug') ?></label>
                <input id="edit_forum_category_slug" type="text" name="slug" class="form-control" value="<?= esc(old('slug', $category['slug'] ?? '')) ?>">
            </div>
            <div class="col-12">
                <label class="form-label" for="edit_forum_category_description"><?= lang('App.AdminForum.form.description') ?></label>
                <textarea id="edit_forum_category_description" name="description" class="form-control" rows="5"><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="edit_forum_category_order"><?= lang('App.AdminForum.form.sort_order') ?></label>
                <input id="edit_forum_category_order" type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', (string) ($category['sort_order'] ?? 0))) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label d-block"><?= lang('App.AdminForum.form.active') ?></label>
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="edit_forum_category_active" name="is_active" value="1" <?= old('is_active', ! empty($category['is_active']) ? '1' : '') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="edit_forum_category_active"><?= lang('App.AdminForum.form.active_label') ?></label>
                </div>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2 mt-2">
                <button type="submit" class="btn btn-success"><?= lang('App.Common.save') ?></button>
                <a href="<?= base_url('admin/forum/categories') ?>" class="btn btn-outline-secondary"><?= lang('App.Common.cancel') ?></a>
            </div>
        </form>
    </article>
</section>
<?= $this->endSection() ?>
