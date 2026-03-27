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

    <div class="workspace-hero workspace-hero-inspector mb-4 p-4 p-lg-5">
        <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-end">
            <div>
                <span class="workspace-chip mb-3"><?= lang('App.Dashboard.Inspector.badge') ?></span>
                <h1 class="h2 fw-bold mb-2"><?= lang('App.Dashboard.Inspector.title') ?></h1>
                <p class="mb-0 workspace-lead">
                    <?= lang('App.Dashboard.greeting') ?>, <?= esc($display_name ?? '') ?>.
                    <?= lang('App.Dashboard.Inspector.subtitle') ?>
                </p>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Inspector.metrics.my_resources') ?></p>
                <p class="metric-value mb-0"><?= (int) ($my_disciplinary_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Inspector.metrics.my_modules') ?></p>
                <p class="metric-value mb-0"><?= (int) ($my_modules_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Inspector.metrics.pending_comments') ?></p>
                <p class="metric-value mb-0"><?= (int) ($pending_comments_count ?? 0) ?></p>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="metric-card h-100">
                <p class="metric-label"><?= lang('App.Dashboard.Inspector.metrics.regional_downloads') ?></p>
                <p class="metric-value mb-0"><?= (int) ($regional_downloads ?? 0) ?></p>
            </article>
        </div>
    </div>

    <?php if (empty($disciplines ?? [])): ?>
        <div class="alert alert-warning mb-4">
            <?= lang('App.Dashboard.Inspector.warnings.no_discipline') ?>
            <a href="<?= base_url('dashboard/profile') ?>" class="alert-link"><?= lang('App.Dashboard.Inspector.warnings.complete_profile') ?></a>.
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Inspector.forms.resource_title') ?></h2>
                <form method="post" action="<?= base_url('dashboard/inspecteur/resources/upload') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="resource_title" class="form-label"><?= lang('App.Dashboard.columns.title') ?></label>
                        <input type="text" class="form-control" id="resource_title" name="title" value="<?= esc(old('title')) ?>" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="resource_discipline" class="form-label"><?= lang('App.Dashboard.columns.discipline') ?></label>
                            <select class="form-select" id="resource_discipline" name="discipline" required>
                                <option value=""><?= lang('App.Dashboard.forms.select_option') ?></option>
                                <?php foreach (($disciplines ?? []) as $discipline): ?>
                                    <option value="<?= esc($discipline) ?>" <?= old('discipline') === $discipline ? 'selected' : '' ?>>
                                        <?= esc($discipline) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="resource_level" class="form-label"><?= lang('App.Dashboard.columns.level') ?></label>
                            <select class="form-select" id="resource_level" name="niveau">
                                <option value=""><?= lang('App.Dashboard.forms.select_option') ?></option>
                                <?php foreach (($level_options ?? []) as $level): ?>
                                    <option value="<?= esc($level) ?>" <?= old('niveau') === $level ? 'selected' : '' ?>>
                                        <?= esc($level) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label for="resource_description" class="form-label"><?= lang('App.Dashboard.columns.description') ?></label>
                        <textarea class="form-control" id="resource_description" name="description" rows="3"><?= esc(old('description')) ?></textarea>
                    </div>
                    <div class="mt-3">
                        <label for="resource_files" class="form-label"><?= lang('App.Dashboard.Inspector.forms.resource_files') ?></label>
                        <input type="file" class="form-control" id="resource_files" name="files[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif,.mp4,.mp3,.zip">
                        <small class="text-muted"><?= lang('App.Dashboard.Inspector.forms.resource_help') ?></small>
                    </div>
                    <button type="submit" class="btn btn-success mt-3" <?= empty($disciplines ?? []) ? 'disabled' : '' ?>>
                        <?= lang('App.Dashboard.Inspector.forms.resource_submit') ?>
                    </button>
                </form>
            </article>
        </div>

        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Inspector.forms.module_title') ?></h2>
                <form method="post" action="<?= base_url('dashboard/inspecteur/training/create') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="module_title" class="form-label"><?= lang('App.Dashboard.columns.title') ?></label>
                        <input type="text" class="form-control" id="module_title" name="title" value="<?= esc(old('title')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="module_description" class="form-label"><?= lang('App.Dashboard.columns.description') ?></label>
                        <textarea class="form-control" id="module_description" name="description" rows="2"><?= esc(old('description')) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="module_objectives" class="form-label"><?= lang('App.Dashboard.Inspector.forms.module_objectives') ?></label>
                        <textarea class="form-control" id="module_objectives" name="objectives" rows="2"><?= esc(old('objectives')) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="module_content" class="form-label"><?= lang('App.Dashboard.Inspector.forms.module_content') ?></label>
                        <textarea class="form-control" id="module_content" name="content" rows="4" required><?= esc(old('content')) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="module_quiz" class="form-label"><?= lang('App.Dashboard.Inspector.forms.module_quiz') ?></label>
                        <textarea class="form-control font-monospace" id="module_quiz" name="quiz" rows="5" required><?= esc(old('quiz', '[{"question":"Question 1","options":["A","B","C"],"correct_index":1},{"question":"Question 2","options":["A","B","C"],"correct_index":0},{"question":"Question 3","options":["A","B","C"],"correct_index":2},{"question":"Question 4","options":["A","B","C"],"correct_index":1},{"question":"Question 5","options":["A","B","C"],"correct_index":0}]')) ?></textarea>
                        <small class="text-muted"><?= lang('App.Dashboard.Inspector.forms.module_quiz_help') ?></small>
                    </div>
                    <div class="mb-3">
                        <label for="module_duration" class="form-label"><?= lang('App.Dashboard.Inspector.forms.module_duration') ?></label>
                        <input type="number" class="form-control" id="module_duration" name="duration_minutes" min="0" value="<?= esc(old('duration_minutes')) ?>">
                    </div>
                    <button type="submit" class="btn btn-success"><?= lang('App.Dashboard.Inspector.forms.module_submit') ?></button>
                </form>
            </article>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Inspector.sections.pending_comments') ?></h2>
                <?php if (! empty($pending_comments ?? [])): ?>
                    <div class="d-grid gap-3">
                        <?php foreach (($pending_comments ?? []) as $comment): ?>
                            <div class="workspace-list-item">
                                <p class="mb-1 fw-semibold"><?= esc($comment['resource_title'] ?? '-') ?></p>
                                <p class="small text-muted mb-2"><?= esc($comment['discipline'] ?? '-') ?> · <?= esc(date('d/m/Y H:i', strtotime((string) ($comment['created_at'] ?? date('Y-m-d H:i:s'))))) ?></p>
                                <p class="mb-3"><?= esc($comment['content'] ?? '') ?></p>
                                <div class="d-flex flex-wrap gap-2">
                                    <form method="post" action="<?= base_url('dashboard/inspecteur/comments/moderate/' . (int) $comment['id']) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="decision" value="approve">
                                        <button type="submit" class="btn btn-sm btn-success"><?= lang('App.Dashboard.Inspector.actions.approve') ?></button>
                                    </form>
                                    <form method="post" action="<?= base_url('dashboard/inspecteur/comments/moderate/' . (int) $comment['id']) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="decision" value="reject">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><?= lang('App.Dashboard.Inspector.actions.reject') ?></button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Inspector.empty.pending_comments') ?></p>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-xl-5">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Inspector.sections.my_resources') ?></h2>
                <?php if (! empty($my_disciplinary ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($my_disciplinary ?? []) as $resource): ?>
                            <li class="workspace-list-item">
                                <a href="<?= base_url('resources/detail/' . (int) $resource['id']) ?>" class="link-success text-decoration-none fw-semibold">
                                    <?= esc($resource['title'] ?? '') ?>
                                </a>
                                <p class="small text-muted mb-0">
                                    <?= esc($resource['discipline'] ?? '-') ?> ·
                                    <?= esc((string) ($resource['downloads'] ?? 0)) ?> <?= lang('App.Dashboard.Inspector.metrics.downloads_short') ?>
                                </p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Inspector.empty.my_resources') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.Inspector.sections.my_modules') ?></h2>
                <?php if (! empty($my_modules ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($my_modules ?? []) as $module): ?>
                            <li class="workspace-list-item">
                                <a href="<?= base_url('dashboard/training/show/' . (int) ($module['id'] ?? 0)) ?>" class="link-success text-decoration-none fw-semibold">
                                    <?= esc($module['title'] ?? '') ?>
                                </a>
                                <p class="small text-muted mb-0"><?= esc((string) ($module['duration_minutes'] ?? 0)) ?> min</p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.Inspector.empty.my_modules') ?></p>
                <?php endif; ?>
            </article>
        </div>
        <div class="col-xl-6">
            <article class="workspace-panel p-4 h-100">
                <h2 class="h5 mb-3"><?= lang('App.Dashboard.sections.upcoming_events') ?></h2>
                <?php if (! empty($upcoming_events ?? [])): ?>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <?php foreach (($upcoming_events ?? []) as $event): ?>
                            <li class="workspace-list-item">
                                <p class="mb-1 fw-semibold"><?= esc($event['title'] ?? '') ?></p>
                                <p class="small text-muted mb-0"><?= esc(date('d/m/Y', strtotime((string) ($event['date_debut'] ?? date('Y-m-d'))))) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0"><?= lang('App.Dashboard.empty.upcoming_events') ?></p>
                <?php endif; ?>
            </article>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
