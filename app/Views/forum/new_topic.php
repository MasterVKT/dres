<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<section class="container py-5 forum-page">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="forum-compose-shell p-4 p-lg-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="forum-compose-aside h-100">
                    <span class="workspace-chip mb-3"><?= lang('App.Forum.badge') ?></span>
                    <h1 class="h3 fw-bold mb-3"><?= lang('App.Forum.new_topic_title') ?></h1>
                    <p class="mb-0"><?= lang('App.Forum.new_topic_intro') ?></p>
                </div>
            </div>
            <div class="col-lg-8">
                <form method="post" action="<?= base_url('dashboard/forum/create') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="forum_category_id" class="form-label"><?= lang('App.Forum.form.category') ?></label>
                        <select id="forum_category_id" name="category_id" class="form-select" required>
                            <option value=""><?= lang('App.Forum.form.select_category') ?></option>
                            <?php foreach (($categories ?? []) as $category): ?>
                                <option value="<?= (int) ($category['id'] ?? 0) ?>" <?= old('category_id') == ($category['id'] ?? null) ? 'selected' : '' ?>>
                                    <?= esc($category['name'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="forum_title" class="form-label"><?= lang('App.Forum.form.title') ?></label>
                        <input id="forum_title" type="text" name="title" class="form-control" value="<?= esc(old('title')) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="forum_content" class="form-label"><?= lang('App.Forum.form.message') ?></label>
                        <textarea id="forum_content" name="content" class="form-control" rows="8" required><?= esc(old('content')) ?></textarea>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-success"><?= lang('App.Forum.actions.create_topic') ?></button>
                        <a href="<?= base_url('dashboard/forum') ?>" class="btn btn-outline-secondary"><?= lang('App.Common.cancel') ?></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
