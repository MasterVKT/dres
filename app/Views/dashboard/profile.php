<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<?php
$profile = is_array($profile ?? null) ? $profile : [];
$user = is_array($user ?? null) ? $user : [];
$opts = is_array($reference_options ?? null) ? $reference_options : [];
$childrenRows = old('children') ?? ($children ?? [[]]);
$degreeRows = old('degrees') ?? ($degrees ?? [[]]);
$careerRows = old('career_history') ?? ($career_history ?? [[]]);
$trainingRows = old('trainings') ?? ($trainings ?? [[]]);
$selectedDisciplines = old('matieres_enseignees');
if (! is_array($selectedDisciplines)) {
    $selectedDisciplines = [];
    $rawDisciplines = $profile['matieres_enseignees'] ?? $profile['disciplines'] ?? null;
    if (is_string($rawDisciplines)) {
        $selectedDisciplines = json_decode($rawDisciplines, true) ?: [];
    }
}
$checklist = is_array($completion_checklist ?? null) ? $completion_checklist : [];
$photoUrl = ! empty($user['photo']) ? base_url('files/photo/' . $user['photo']) : null;
$selectPlaceholder = lang('App.Dashboard.forms.select_option');
?>
<section class="container py-5 profile-page">
    <?php foreach (['success', 'error'] as $flashType): ?>
        <?php if (session()->getFlashdata($flashType)): ?>
            <div class="alert alert-<?= $flashType === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata($flashType)) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="profile-hero mb-4 p-4 p-lg-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="section-kicker"><?= lang('App.Profile.title') ?></span>
                <h1 class="section-title mb-3"><?= lang('App.Profile.title') ?></h1>
                <p class="workspace-lead mb-0"><?= lang('App.Profile.subtitle') ?></p>
            </div>
            <div class="col-lg-4">
                <div class="profile-progress-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold"><?= lang('App.Profile.completion') ?></span>
                        <span class="display-6 fw-bold"><?= (int) ($completion_percentage ?? 0) ?>%</span>
                    </div>
                    <div class="progress profile-progress-bar"><div class="progress-bar bg-success" style="width: <?= (int) ($completion_percentage ?? 0) ?>%;"></div></div>
                </div>
            </div>
        </div>
    </div>

    <form method="post" action="<?= base_url('dashboard/profile') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="d-grid gap-4">
                    <article class="profile-section-card p-4">
                        <h2 class="h4 mb-3"><?= lang('App.Profile.section_identity') ?></h2>
                        <div class="row g-3 align-items-start">
                            <div class="col-md-4">
                                <label class="form-label"><?= lang('App.Profile.photo') ?></label>
                                <div class="profile-photo-panel mb-3"><?= $photoUrl ? '<img src="' . esc($photoUrl) . '" alt="" class="profile-photo-preview">' : '<div class="profile-photo-placeholder">DRES</div>' ?></div>
                                <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp">
                                <small class="text-muted d-block mt-2"><?= lang('App.Profile.photo_help') ?></small>
                            </div>
                            <div class="col-md-8">
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Auth.matricule') ?></label><input type="text" class="form-control" value="<?= esc($user['matricule'] ?? '-') ?>" disabled></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Auth.email') ?></label><input type="text" class="form-control" value="<?= esc($user['email'] ?? '-') ?>" disabled></div>
                                    <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.identity.civilite') ?></label><select name="civilite" class="form-select" required><option value=""><?= esc($selectPlaceholder) ?></option><?php foreach (($opts['civilites'] ?? []) as $option): ?><option value="<?= esc($option) ?>" <?= old('civilite', $profile['civilite'] ?? '') === $option ? 'selected' : '' ?>><?= esc($option) ?></option><?php endforeach; ?></select></div>
                                    <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.identity.sexe') ?></label><select name="sexe" class="form-select" required><option value=""><?= esc($selectPlaceholder) ?></option><?php foreach (($opts['sexes'] ?? []) as $option): ?><option value="<?= esc($option) ?>" <?= old('sexe', $profile['sexe'] ?? '') === $option ? 'selected' : '' ?>><?= esc($option) ?></option><?php endforeach; ?></select></div>
                                    <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.identity.langue_enseignement') ?></label><select name="langue_enseignement" class="form-select" required><option value=""><?= esc($selectPlaceholder) ?></option><?php foreach (($opts['teaching_languages'] ?? []) as $option): ?><option value="<?= esc($option) ?>" <?= old('langue_enseignement', $profile['langue_enseignement'] ?? '') === $option ? 'selected' : '' ?>><?= esc($option) ?></option><?php endforeach; ?></select></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.nom') ?></label><input type="text" name="nom" class="form-control" value="<?= esc(old('nom', $profile['nom'] ?? '')) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.prenom') ?></label><input type="text" name="prenom" class="form-control" value="<?= esc(old('prenom', $profile['prenom'] ?? '')) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.date_naissance') ?></label><input type="date" name="date_naissance" class="form-control" value="<?= esc(old('date_naissance', $profile['date_naissance'] ?? '')) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.lieu_naissance') ?></label><input type="text" name="lieu_naissance" class="form-control" value="<?= esc(old('lieu_naissance', $profile['lieu_naissance'] ?? '')) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.region_origine') ?></label><select name="region_origine" class="form-select" data-origin-region required><option value=""><?= esc($selectPlaceholder) ?></option><?php foreach (($opts['regions'] ?? []) as $region): ?><option value="<?= esc($region) ?>" <?= old('region_origine', $profile['region_origine'] ?? '') === $region ? 'selected' : '' ?>><?= esc($region) ?></option><?php endforeach; ?></select></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.departement_origine') ?></label><select name="departement_origine" class="form-select" data-origin-department required><option value=""><?= esc($selectPlaceholder) ?></option><?php foreach (($origin_departments ?? []) as $department): ?><option value="<?= esc($department) ?>" <?= old('departement_origine', $profile['departement_origine'] ?? '') === $department ? 'selected' : '' ?>><?= esc($department) ?></option><?php endforeach; ?></select></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.telephone') ?></label><input type="text" name="telephone" class="form-control" value="<?= esc(old('telephone', $profile['telephone'] ?? '')) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.ethnie') ?></label><input type="text" name="ethnie" class="form-control" value="<?= esc(old('ethnie', $profile['ethnie'] ?? '')) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.numero_cni') ?></label><input type="text" name="numero_cni" class="form-control" value="<?= esc(old('numero_cni', $profile['numero_cni'] ?? '')) ?>" required></div>
                                    <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.identity.numero_nui') ?></label><input type="text" name="numero_nui" class="form-control" value="<?= esc(old('numero_nui', $profile['numero_nui'] ?? '')) ?>" required></div>
                                    <div class="col-12"><label class="form-label"><?= lang('App.Profile.identity.adresse_residence') ?></label><input type="text" name="adresse_residence" class="form-control" value="<?= esc(old('adresse_residence', $profile['adresse_residence'] ?? '')) ?>" required></div>
                                </div>
                            </div>
                        </div>
                    </article>
                    <article class="profile-section-card p-4">
                        <h2 class="h4 mb-3"><?= lang('App.Profile.section_post') ?></h2>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.post.grade') ?></label><input type="text" name="grade" class="form-control" value="<?= esc(old('grade', $profile['grade'] ?? '')) ?>" required></div>
                            <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.post.fonction') ?></label><input type="text" name="fonction" class="form-control" value="<?= esc(old('fonction', $profile['fonction'] ?? '')) ?>" required></div>
                            <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.post.structure_actuelle') ?></label><input type="text" name="structure_actuelle" class="form-control" value="<?= esc(old('structure_actuelle', $profile['structure_actuelle'] ?? '')) ?>" required></div>
                            <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.post.service_actuel') ?></label><input type="text" name="service_actuel" class="form-control" value="<?= esc(old('service_actuel', $profile['service_actuel'] ?? '')) ?>" required></div>
                            <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.post.region_service') ?></label><select name="region_service" class="form-select" required><option value="Littoral" selected>Littoral</option></select></div>
                            <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.post.departement_service') ?></label><select name="departement_service" class="form-select" required><option value=""><?= esc($selectPlaceholder) ?></option><?php foreach (($service_departments ?? []) as $department): ?><option value="<?= esc($department) ?>" <?= old('departement_service', $profile['departement_service'] ?? '') === $department ? 'selected' : '' ?>><?= esc($department) ?></option><?php endforeach; ?></select></div>
                            <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.post.etablissement') ?></label><select name="etablissement_id" class="form-select" required><option value=""><?= esc($selectPlaceholder) ?></option><?php foreach (($establishments ?? []) as $establishment): ?><option value="<?= (int) $establishment['id'] ?>" <?= (string) old('etablissement_id', $profile['etablissement_id'] ?? '') === (string) $establishment['id'] ? 'selected' : '' ?>><?= esc($establishment['nom']) ?></option><?php endforeach; ?></select></div>
                        </div>
                    </article>
                    <article class="profile-section-card p-4">
                        <h2 class="h4 mb-3"><?= lang('App.Profile.section_family') ?></h2>
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.family.statut_matrimonial') ?></label><select name="statut_matrimonial" class="form-select" required><option value=""><?= esc($selectPlaceholder) ?></option><?php foreach (($opts['marital_statuses'] ?? []) as $status): ?><option value="<?= esc($status) ?>" <?= old('statut_matrimonial', $profile['statut_matrimonial'] ?? '') === $status ? 'selected' : '' ?>><?= esc($status) ?></option><?php endforeach; ?></select></div>
                            <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.family.nombre_enfants') ?></label><input type="number" min="0" name="nombre_enfants" class="form-control" value="<?= esc(old('nombre_enfants', $profile['nombre_enfants'] ?? '0')) ?>" required></div>
                            <div class="col-md-4"><label class="form-label"><?= lang('App.Profile.family.nombre_conjoints') ?></label><input type="number" min="0" name="nombre_conjoints" class="form-control" value="<?= esc(old('nombre_conjoints', $profile['nombre_conjoints'] ?? '1')) ?>" required></div>
                            <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.family.conjoint_nom') ?></label><input type="text" name="conjoint_nom" class="form-control" value="<?= esc(old('conjoint_nom', $profile['conjoint_nom'] ?? '')) ?>"></div>
                            <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.family.conjoint_fonction') ?></label><input type="text" name="conjoint_fonction" class="form-control" value="<?= esc(old('conjoint_fonction', $profile['conjoint_fonction'] ?? '')) ?>"></div>
                            <?php foreach (['conjoint_minesec' => 'App.Profile.family.conjoint_minesec', 'is_handicape' => 'App.Profile.family.is_handicape', 'has_declared_children' => 'App.Profile.family.has_declared_children'] as $field => $label): ?>
                                <div class="col-md-4"><label class="form-label"><?= lang($label) ?></label><select name="<?= esc($field) ?>" class="form-select" required><?php foreach (($opts['boolean_choices'] ?? []) as $value => $choiceLabel): ?><option value="<?= esc($value) ?>" <?= (string) old($field, (string) ($profile[$field] ?? '0')) === (string) $value ? 'selected' : '' ?>><?= esc($choiceLabel) ?></option><?php endforeach; ?></select></div>
                            <?php endforeach; ?>
                            <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.family.employeur_conjoint') ?></label><input type="text" name="employeur_conjoint" class="form-control" value="<?= esc(old('employeur_conjoint', $profile['employeur_conjoint'] ?? '')) ?>"></div>
                            <div class="col-md-6"><label class="form-label"><?= lang('App.Profile.family.arrondissement_residence_conjoint') ?></label><input type="text" name="arrondissement_residence_conjoint" class="form-control" value="<?= esc(old('arrondissement_residence_conjoint', $profile['arrondissement_residence_conjoint'] ?? '')) ?>"></div>
                        </div>
                    </article>
                    <article class="profile-section-card p-4">
                        <h2 class="h4 mb-3"><?= lang('App.Profile.section_administrative') ?></h2>
                        <div class="row g-3">
                            <?php foreach ([['categorie','App.Profile.administrative.categorie','text'],['classe_echelon','App.Profile.administrative.classe_echelon','text'],['indice','App.Profile.administrative.indice','text'],['date_integration','App.Profile.administrative.date_integration','date'],['specialite_recrutement','App.Profile.administrative.specialite_recrutement','text'],['ecole_formation','App.Profile.administrative.ecole_formation','text'],['date_prise_service_poste_actuel','App.Profile.administrative.date_prise_service_poste_actuel','date'],['anciennete_enseignement_ans','App.Profile.administrative.anciennete_enseignement_ans','number'],['charge_horaire_hebdo','App.Profile.administrative.charge_horaire_hebdo','number'],['position_administrative','App.Profile.administrative.position_administrative','text']] as $field): ?>
                                <div class="col-md-<?= in_array($field[0], ['categorie','classe_echelon','indice','anciennete_enseignement_ans','charge_horaire_hebdo','position_administrative'], true) ? '4' : '6' ?>"><label class="form-label"><?= lang($field[1]) ?></label><input type="<?= esc($field[2]) ?>" <?= $field[2] === 'number' ? 'min="0"' : '' ?> name="<?= esc($field[0]) ?>" class="form-control" value="<?= esc(old($field[0], $profile[$field[0]] ?? '')) ?>" required></div>
                            <?php endforeach; ?>
                            <div class="col-12">
                                <label class="form-label"><?= lang('App.Profile.administrative.matieres_enseignees') ?></label>
                                <div class="profile-checkbox-grid"><?php foreach (($opts['disciplines'] ?? []) as $discipline): ?><label class="profile-check-pill"><input type="checkbox" name="matieres_enseignees[]" value="<?= esc($discipline) ?>" <?= in_array($discipline, $selectedDisciplines, true) ? 'checked' : '' ?>><span><?= esc($discipline) ?></span></label><?php endforeach; ?></div>
                            </div>
                        </div>
                    </article>
                    <?php
                    $repeaters = [
                        'children' => ['title' => 'App.Profile.section_children', 'add' => 'App.Profile.rows.add_child', 'rows' => $childrenRows],
                        'degrees' => ['title' => 'App.Profile.section_degrees', 'add' => 'App.Profile.rows.add_degree', 'rows' => $degreeRows],
                        'career_history' => ['title' => 'App.Profile.section_career', 'add' => 'App.Profile.rows.add_career', 'rows' => $careerRows],
                        'trainings' => ['title' => 'App.Profile.section_trainings', 'add' => 'App.Profile.rows.add_training', 'rows' => $trainingRows],
                    ];
                    ?>
                    <?php foreach ($repeaters as $name => $meta): ?>
                        <article class="profile-section-card p-4">
                            <div class="d-flex justify-content-between align-items-center gap-3 mb-3"><h2 class="h4 mb-0"><?= lang($meta['title']) ?></h2><button type="button" class="btn btn-outline-success btn-sm" data-repeater-add="<?= esc($name) ?>"><?= lang($meta['add']) ?></button></div>
                            <?php if ($name === 'trainings'): ?><div class="mb-3 col-md-4 px-0"><label class="form-label"><?= lang('App.Profile.training.has_training_history') ?></label><select name="has_training_history" class="form-select" required><?php foreach (($opts['boolean_choices'] ?? []) as $value => $choiceLabel): ?><option value="<?= esc($value) ?>" <?= (string) old('has_training_history', (string) ($profile['has_training_history'] ?? '0')) === (string) $value ? 'selected' : '' ?>><?= esc($choiceLabel) ?></option><?php endforeach; ?></select></div><?php endif; ?>
                            <div class="d-grid gap-3" data-repeater-list="<?= esc($name) ?>">
                                <?php foreach ($meta['rows'] as $index => $row): ?>
                                    <div class="profile-repeater-item" data-repeater-item>
                                        <div class="row g-3">
                                            <?php if ($name === 'children'): ?>
                                                <div class="col-md-4"><input type="text" name="children[<?= (int) $index ?>][nom_complet]" class="form-control" placeholder="<?= esc(lang('App.Profile.children.nom_complet')) ?>" value="<?= esc($row['nom_complet'] ?? '') ?>"></div><div class="col-md-3"><input type="date" name="children[<?= (int) $index ?>][date_naissance]" class="form-control" value="<?= esc($row['date_naissance'] ?? '') ?>"></div><div class="col-md-3"><input type="text" name="children[<?= (int) $index ?>][lieu_naissance]" class="form-control" placeholder="<?= esc(lang('App.Profile.children.lieu_naissance')) ?>" value="<?= esc($row['lieu_naissance'] ?? '') ?>"></div><div class="col-md-2 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100" data-repeater-remove><?= lang('App.Profile.rows.remove') ?></button></div><div class="col-md-8"><input type="text" name="children[<?= (int) $index ?>][autre_parent]" class="form-control" placeholder="<?= esc(lang('App.Profile.children.autre_parent')) ?>" value="<?= esc($row['autre_parent'] ?? '') ?>"></div><div class="col-md-4"><select name="children[<?= (int) $index ?>][prestations]" class="form-select"><?php foreach (($opts['boolean_choices'] ?? []) as $value => $choiceLabel): ?><option value="<?= esc($value) ?>" <?= (string) ($row['prestations'] ?? '0') === (string) $value ? 'selected' : '' ?>><?= esc($choiceLabel) ?></option><?php endforeach; ?></select></div>
                                            <?php elseif ($name === 'degrees'): ?>
                                                <div class="col-md-3"><select name="degrees[<?= (int) $index ?>][type_degree]" class="form-select"><?php foreach (($opts['degree_types'] ?? []) as $value => $choiceLabel): ?><option value="<?= esc($value) ?>" <?= ($row['type_degree'] ?? 'autre') === $value ? 'selected' : '' ?>><?= esc($choiceLabel) ?></option><?php endforeach; ?></select></div><div class="col-md-4"><input type="text" name="degrees[<?= (int) $index ?>][intitule]" class="form-control" placeholder="<?= esc(lang('App.Profile.degrees.intitule')) ?>" value="<?= esc($row['intitule'] ?? '') ?>"></div><div class="col-md-2"><input type="text" name="degrees[<?= (int) $index ?>][niveau]" class="form-control" placeholder="<?= esc(lang('App.Profile.degrees.niveau')) ?>" value="<?= esc($row['niveau'] ?? '') ?>"></div><div class="col-md-3 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100" data-repeater-remove><?= lang('App.Profile.rows.remove') ?></button></div><div class="col-md-4"><input type="text" name="degrees[<?= (int) $index ?>][specialite]" class="form-control" placeholder="<?= esc(lang('App.Profile.degrees.specialite')) ?>" value="<?= esc($row['specialite'] ?? '') ?>"></div><div class="col-md-4"><input type="text" name="degrees[<?= (int) $index ?>][institution]" class="form-control" placeholder="<?= esc(lang('App.Profile.degrees.institution')) ?>" value="<?= esc($row['institution'] ?? '') ?>"></div><div class="col-md-4"><input type="text" name="degrees[<?= (int) $index ?>][annee]" class="form-control" placeholder="<?= esc(lang('App.Profile.degrees.annee')) ?>" value="<?= esc($row['annee'] ?? '') ?>"></div>
                                            <?php elseif ($name === 'career_history'): ?>
                                                <div class="col-md-3"><input type="text" name="career_history[<?= (int) $index ?>][grade]" class="form-control" placeholder="<?= esc(lang('App.Profile.career.grade')) ?>" value="<?= esc($row['grade'] ?? '') ?>"></div><div class="col-md-3"><input type="text" name="career_history[<?= (int) $index ?>][fonction]" class="form-control" placeholder="<?= esc(lang('App.Profile.career.fonction')) ?>" value="<?= esc($row['fonction'] ?? '') ?>"></div><div class="col-md-4"><input type="text" name="career_history[<?= (int) $index ?>][structure]" class="form-control" placeholder="<?= esc(lang('App.Profile.career.structure')) ?>" value="<?= esc($row['structure'] ?? '') ?>"></div><div class="col-md-2 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100" data-repeater-remove><?= lang('App.Profile.rows.remove') ?></button></div><div class="col-md-6"><input type="date" name="career_history[<?= (int) $index ?>][date_prise_service]" class="form-control" value="<?= esc($row['date_prise_service'] ?? '') ?>"></div><div class="col-md-6"><input type="text" name="career_history[<?= (int) $index ?>][numero_acte]" class="form-control" placeholder="<?= esc(lang('App.Profile.career.numero_acte')) ?>" value="<?= esc($row['numero_acte'] ?? '') ?>"></div>
                                            <?php else: ?>
                                                <div class="col-md-4"><input type="text" name="trainings[<?= (int) $index ?>][intitule]" class="form-control" placeholder="<?= esc(lang('App.Profile.training.intitule')) ?>" value="<?= esc($row['intitule'] ?? '') ?>"></div><div class="col-md-4"><input type="text" name="trainings[<?= (int) $index ?>][institution]" class="form-control" placeholder="<?= esc(lang('App.Profile.training.institution')) ?>" value="<?= esc($row['institution'] ?? '') ?>"></div><div class="col-md-2"><input type="text" name="trainings[<?= (int) $index ?>][pays]" class="form-control" placeholder="<?= esc(lang('App.Profile.training.pays')) ?>" value="<?= esc($row['pays'] ?? '') ?>"></div><div class="col-md-2 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100" data-repeater-remove><?= lang('App.Profile.rows.remove') ?></button></div><div class="col-md-3"><input type="date" name="trainings[<?= (int) $index ?>][date_debut]" class="form-control" value="<?= esc($row['date_debut'] ?? '') ?>"></div><div class="col-md-3"><input type="date" name="trainings[<?= (int) $index ?>][date_fin]" class="form-control" value="<?= esc($row['date_fin'] ?? '') ?>"></div><div class="col-md-6"><input type="text" name="trainings[<?= (int) $index ?>][benefices_competences]" class="form-control" placeholder="<?= esc(lang('App.Profile.training.benefices_competences')) ?>" value="<?= esc($row['benefices_competences'] ?? '') ?>"></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-xl-4">
                <aside class="profile-sticky-summary d-grid gap-4">
                    <article class="profile-summary-card p-4"><h2 class="h5 mb-3"><?= lang('App.Profile.summary_title') ?></h2><div class="progress profile-progress-bar mb-3"><div class="progress-bar bg-success" style="width: <?= (int) ($completion_percentage ?? 0) ?>%;"></div></div><p class="mb-0 fw-semibold"><?= (int) ($completion_percentage ?? 0) ?>%</p></article>
                    <article class="profile-summary-card p-4"><h2 class="h5 mb-3"><?= lang('App.Profile.checklist_title') ?></h2><ul class="list-unstyled d-grid gap-2 mb-0"><?php foreach ($checklist as $key => $done): ?><li class="profile-checklist-item <?= $done ? 'is-done' : '' ?>"><span class="profile-checklist-bullet"><?= $done ? 'OK' : '...' ?></span><span><?= esc(lang('App.Profile.checklist.' . $key)) ?></span></li><?php endforeach; ?></ul></article>
                    <div class="d-grid gap-2"><button type="submit" class="btn btn-success btn-lg"><?= lang('App.Profile.save') ?></button><a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary"><?= lang('App.Profile.back_dashboard') ?></a></div>
                </aside>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const departmentsByRegion = <?= json_encode($reference_options['departments_by_region'] ?? [], JSON_UNESCAPED_UNICODE) ?>;
    const regionSelect = document.querySelector('[data-origin-region]');
    const departmentSelect = document.querySelector('[data-origin-department]');
    const selectPlaceholder = <?= json_encode($selectPlaceholder, JSON_UNESCAPED_UNICODE) ?>;

    if (departmentSelect) {
        departmentSelect.dataset.current = departmentSelect.value;
    }

    if (regionSelect && departmentSelect) {
        const rebuild = function () {
            const currentValue = departmentSelect.dataset.current || '';
            const departments = departmentsByRegion[regionSelect.value] || [];
            departmentSelect.innerHTML = '<option value="">' + selectPlaceholder + '</option>';
            departments.forEach(function (department) {
                const option = document.createElement('option');
                option.value = department;
                option.textContent = department;
                if (department === currentValue) option.selected = true;
                departmentSelect.appendChild(option);
            });
        };
        regionSelect.addEventListener('change', function () {
            departmentSelect.dataset.current = '';
            rebuild();
        });
        rebuild();
    }

    const templates = {
        children: <?= json_encode('<div class="profile-repeater-item" data-repeater-item><div class="row g-3"><div class="col-md-4"><input type="text" name="children[__INDEX__][nom_complet]" class="form-control" placeholder="' . lang('App.Profile.children.nom_complet') . '"></div><div class="col-md-3"><input type="date" name="children[__INDEX__][date_naissance]" class="form-control"></div><div class="col-md-3"><input type="text" name="children[__INDEX__][lieu_naissance]" class="form-control" placeholder="' . lang('App.Profile.children.lieu_naissance') . '"></div><div class="col-md-2 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100" data-repeater-remove>' . lang('App.Profile.rows.remove') . '</button></div><div class="col-md-8"><input type="text" name="children[__INDEX__][autre_parent]" class="form-control" placeholder="' . lang('App.Profile.children.autre_parent') . '"></div><div class="col-md-4"><select name="children[__INDEX__][prestations]" class="form-select"><option value="1">' . ($opts['boolean_choices']['1'] ?? 'Oui') . '</option><option value="0" selected>' . ($opts['boolean_choices']['0'] ?? 'Non') . '</option></select></div></div></div>', JSON_UNESCAPED_UNICODE) ?>,
        degrees: <?= json_encode('<div class="profile-repeater-item" data-repeater-item><div class="row g-3"><div class="col-md-3"><select name="degrees[__INDEX__][type_degree]" class="form-select"><option value="recrutement">' . ($opts['degree_types']['recrutement'] ?? 'Recrutement') . '</option><option value="entree_ens">' . ($opts['degree_types']['entree_ens'] ?? 'ENS') . '</option><option value="autre">' . ($opts['degree_types']['autre'] ?? 'Autre') . '</option></select></div><div class="col-md-4"><input type="text" name="degrees[__INDEX__][intitule]" class="form-control" placeholder="' . lang('App.Profile.degrees.intitule') . '"></div><div class="col-md-2"><input type="text" name="degrees[__INDEX__][niveau]" class="form-control" placeholder="' . lang('App.Profile.degrees.niveau') . '"></div><div class="col-md-3 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100" data-repeater-remove>' . lang('App.Profile.rows.remove') . '</button></div><div class="col-md-4"><input type="text" name="degrees[__INDEX__][specialite]" class="form-control" placeholder="' . lang('App.Profile.degrees.specialite') . '"></div><div class="col-md-4"><input type="text" name="degrees[__INDEX__][institution]" class="form-control" placeholder="' . lang('App.Profile.degrees.institution') . '"></div><div class="col-md-4"><input type="text" name="degrees[__INDEX__][annee]" class="form-control" placeholder="' . lang('App.Profile.degrees.annee') . '"></div></div></div>', JSON_UNESCAPED_UNICODE) ?>,
        career_history: <?= json_encode('<div class="profile-repeater-item" data-repeater-item><div class="row g-3"><div class="col-md-3"><input type="text" name="career_history[__INDEX__][grade]" class="form-control" placeholder="' . lang('App.Profile.career.grade') . '"></div><div class="col-md-3"><input type="text" name="career_history[__INDEX__][fonction]" class="form-control" placeholder="' . lang('App.Profile.career.fonction') . '"></div><div class="col-md-4"><input type="text" name="career_history[__INDEX__][structure]" class="form-control" placeholder="' . lang('App.Profile.career.structure') . '"></div><div class="col-md-2 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100" data-repeater-remove>' . lang('App.Profile.rows.remove') . '</button></div><div class="col-md-6"><input type="date" name="career_history[__INDEX__][date_prise_service]" class="form-control"></div><div class="col-md-6"><input type="text" name="career_history[__INDEX__][numero_acte]" class="form-control" placeholder="' . lang('App.Profile.career.numero_acte') . '"></div></div></div>', JSON_UNESCAPED_UNICODE) ?>,
        trainings: <?= json_encode('<div class="profile-repeater-item" data-repeater-item><div class="row g-3"><div class="col-md-4"><input type="text" name="trainings[__INDEX__][intitule]" class="form-control" placeholder="' . lang('App.Profile.training.intitule') . '"></div><div class="col-md-4"><input type="text" name="trainings[__INDEX__][institution]" class="form-control" placeholder="' . lang('App.Profile.training.institution') . '"></div><div class="col-md-2"><input type="text" name="trainings[__INDEX__][pays]" class="form-control" placeholder="' . lang('App.Profile.training.pays') . '"></div><div class="col-md-2 d-flex align-items-end"><button type="button" class="btn btn-outline-danger w-100" data-repeater-remove>' . lang('App.Profile.rows.remove') . '</button></div><div class="col-md-3"><input type="date" name="trainings[__INDEX__][date_debut]" class="form-control"></div><div class="col-md-3"><input type="date" name="trainings[__INDEX__][date_fin]" class="form-control"></div><div class="col-md-6"><input type="text" name="trainings[__INDEX__][benefices_competences]" class="form-control" placeholder="' . lang('App.Profile.training.benefices_competences') . '"></div></div></div>', JSON_UNESCAPED_UNICODE) ?>
    };

    document.querySelectorAll('[data-repeater-add]').forEach(function (button) {
        button.addEventListener('click', function () {
            const type = button.getAttribute('data-repeater-add');
            const list = document.querySelector('[data-repeater-list="' + type + '"]');
            if (!list || !templates[type]) return;
            const index = list.querySelectorAll('[data-repeater-item]').length;
            list.insertAdjacentHTML('beforeend', templates[type].replaceAll('__INDEX__', String(index)));
        });
    });

    document.addEventListener('click', function (event) {
        const removeButton = event.target.closest('[data-repeater-remove]');
        if (!removeButton) return;
        const item = removeButton.closest('[data-repeater-item]');
        if (item) item.remove();
    });
});
</script>
<?= $this->endSection() ?>
