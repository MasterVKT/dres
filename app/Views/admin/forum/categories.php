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
            <h1 class="h3 mb-1"><?= lang('App.AdminForum.categories_title') ?></h1>
            <p class="text-muted mb-0"><?= lang('App.AdminForum.categories_intro') ?></p>
        </div>
        <a href="<?= base_url('admin/forum') ?>" class="btn btn-outline-secondary"><?= lang('App.AdminForum.actions.back_forum') ?></a>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.AdminForum.actions.new_category') ?></h2>
                <form method="post" action="<?= base_url('admin/forum/categories') ?>" class="d-grid gap-3">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label" for="forum_category_name"><?= lang('App.AdminForum.form.name') ?></label>
                        <input id="forum_category_name" type="text" name="name" class="form-control" value="<?= esc(old('name')) ?>" required>
                    </div>
                    <div>
                        <label class="form-label" for="forum_category_description"><?= lang('App.AdminForum.form.description') ?></label>
                        <textarea id="forum_category_description" name="description" class="form-control" rows="4"><?= esc(old('description')) ?></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="forum_category_order"><?= lang('App.AdminForum.form.sort_order') ?></label>
                            <input id="forum_category_order" type="number" name="sort_order" class="form-control" value="<?= esc(old('sort_order', '0')) ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label d-block"><?= lang('App.AdminForum.form.active') ?></label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="forum_category_active" name="is_active" value="1" <?= old('is_active', '1') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="forum_category_active"><?= lang('App.AdminForum.form.active_label') ?></label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success"><?= lang('App.Common.save') ?></button>
                </form>
            </article>
        </div>
        <div class="col-xl-7">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.AdminForum.sections.categories') ?></h2>
                <?php if (! empty($categories ?? [])): ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= lang('App.AdminForum.columns.category') ?></th>
                                    <th><?= lang('App.AdminForum.columns.order') ?></th>
                                    <th><?= lang('App.AdminForum.columns.status') ?></th>
                                    <th><?= lang('App.AdminForum.columns.actions') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($categories ?? []) as $category): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold"><?= esc($category['name'] ?? '') ?></div>
                                            <div class="small text-muted"><?= esc($category['description'] ?? '') ?></div>
                                        </td>
                                        <td><?= (int) ($category['sort_order'] ?? 0) ?></td>
                                        <td>
                                            <span class="forum-status-badge <?= ! empty($category['is_active']) ? 'forum-status-visible' : 'forum-status-hidden' ?>">
                                                <?= ! empty($category['is_active']) ? lang('App.AdminForum.status.active') : lang('App.AdminForum.status.inactive') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <a href="<?= base_url('admin/forum/categories/edit/' . (int) ($category['id'] ?? 0)) ?>" class="btn btn-outline-success btn-sm"><?= lang('App.AdminForum.actions.edit_category') ?></a>
                                                <form method="post" action="<?= base_url('admin/forum/categories/toggle/' . (int) ($category['id'] ?? 0)) ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                                        <?= ! empty($category['is_active']) ? lang('App.AdminForum.actions.deactivate') : lang('App.AdminForum.actions.activate') ?>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.AdminForum.empty_categories') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
